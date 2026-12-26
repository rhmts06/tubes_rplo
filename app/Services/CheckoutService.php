<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    /**
     * Menyimpan transaksi penjualan dan mengurangi stok produk.
     * Harga selalu diambil dari database (bukan dari browser) agar total akurat.
     *
     * @param  array<int, array{product_id:int, quantity:int, price_type?:'satuan'|'grosir'}>  $items
     */
    public function process(User $user, array $items, string $paymentMethod, ?string $customerName = null): Transaction
    {
        return DB::transaction(function () use ($user, $items, $paymentMethod, $customerName) {
            // Gabungkan baris dengan tipe harga sama, tetapi pertahankan tipe berbeda.
            $wanted = [];
            $wantedLines = [];
            foreach ($items as $item) {
                $id = (int) $item['product_id'];
                $quantity = (int) $item['quantity'];
                $priceType = ($item['price_type'] ?? 'satuan') === 'grosir' ? 'grosir' : 'satuan';
                $wanted[$id] = ($wanted[$id] ?? 0) + $quantity;
                $wantedLines[$id][$priceType] = ($wantedLines[$id][$priceType] ?? 0) + $quantity;
            }

            $products = Product::whereIn('id', array_keys($wanted))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $lines = [];
            $total = 0;
            $totalCost = 0;

            foreach ($wanted as $productId => $qty) {
                $product = $products->get($productId);

                if (! $product) {
                    throw ValidationException::withMessages([
                        'items' => 'Ada produk di keranjang yang sudah tidak tersedia di katalog.',
                    ]);
                }

                if ($product->stock < $qty) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->name} tidak cukup. Sisa stok: {$product->stock}.",
                    ]);
                }

                foreach ($wantedLines[$productId] as $priceType => $lineQty) {
                    $isWholesale = $priceType === 'grosir' && ! is_null($product->wholesale_price);
                    $unitPrice = $isWholesale ? (int) $product->wholesale_price : (int) $product->sell_price;
                    $unitCost = $isWholesale
                        ? (int) (! is_null($product->wholesale_cost_price) ? $product->wholesale_cost_price : $product->cost_price)
                        : (int) $product->cost_price;
                    $subtotal = $unitPrice * $lineQty;
                    $total += $subtotal;
                    $totalCost += $unitCost * $lineQty;

                    $lines[] = [
                        'product_id' => $product->id,
                        'product_name' => $isWholesale ? "{$product->name} (Grosir)" : $product->name,
                        'quantity' => $lineQty,
                        'price' => $unitPrice,
                        'cost_price' => $unitCost,
                        'subtotal' => $subtotal,
                    ];
                }
            }

            $transaction = Transaction::create([
                'code' => $this->nextCode(),
                'user_id' => $user->id,
                'payment_method' => $paymentMethod,
                'customer_name' => $paymentMethod === Transaction::DEBT ? $customerName : null,
                'total' => $total,
                'total_cost' => $totalCost,
            ]);

            $transaction->items()->createMany($lines);

            foreach ($wanted as $productId => $qty) {
                $products[$productId]->decrement('stock', $qty);
            }

            return $transaction->load('items');
        });
    }

    /**
     * Membatalkan transaksi yang baru disimpan dan mengembalikan stok produk.
     *
     * @return array<int, int> Peta product_id => stock terbaru
     */
    public function cancel(Transaction $transaction): array
    {
        return DB::transaction(function () use ($transaction) {
            $transaction->loadMissing('items');
            $productIds = $transaction->items->pluck('product_id')->unique()->values()->all();

            $products = Product::whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($transaction->items as $item) {
                if ($product = $products->get($item->product_id)) {
                    $product->increment('stock', $item->quantity);
                }
            }

            $transaction->items()->delete();
            $transaction->delete();

            return Product::whereIn('id', $productIds)
                ->pluck('stock', 'id')
                ->all();
        });
    }

    private function nextCode(): string
    {
        $prefix = 'TRX-'.now()->format('ymd').'-';
        $lastCode = Transaction::where('code', 'like', $prefix.'%')
            ->orderByDesc('code')
            ->value('code');
        $lastNum = $lastCode ? (int) substr($lastCode, strlen($prefix)) : 0;

        return $prefix.str_pad((string) ($lastNum + 1), 4, '0', STR_PAD_LEFT);
    }
}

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
     * @param  array<int, array{product_id:int, quantity:int}>  $items
     */
    public function process(User $user, array $items, string $paymentMethod, ?string $customerName = null): Transaction
    {
        return DB::transaction(function () use ($user, $items, $paymentMethod, $customerName) {
            // Gabungkan jika produk yang sama muncul dua kali.
            $wanted = [];
            foreach ($items as $item) {
                $id = (int) $item['product_id'];
                $wanted[$id] = ($wanted[$id] ?? 0) + (int) $item['quantity'];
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

                $subtotal = $product->sell_price * $qty;
                $total += $subtotal;
                $totalCost += $product->cost_price * $qty;

                $lines[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $qty,
                    'price' => $product->sell_price,
                    'cost_price' => $product->cost_price,
                    'subtotal' => $subtotal,
                ];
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

    private function nextCode(): string
    {
        $prefix = 'TRX-'.now()->format('ymd').'-';
        $countToday = Transaction::where('code', 'like', $prefix.'%')->count();

        return $prefix.str_pad((string) ($countToday + 1), 4, '0', STR_PAD_LEFT);
    }
}

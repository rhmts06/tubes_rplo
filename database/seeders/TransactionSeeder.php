<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    /**
     * Riwayat transaksi contoh (tanggal relatif terhadap hari ini).
     * Stok produk tidak dikurangi karena angka stok di ProductSeeder adalah stok saat ini.
     */
    public function run(): void
    {
        if (Transaction::exists()) {
            return;
        }

        $user = User::firstOrFail();
        $products = Product::all()->keyBy('name');
        $rows = json_decode(file_get_contents(database_path('seeders/data/transactions.json')), true);
        $counter = [];

        foreach ($rows as $row) {
            $date = now()->subDays($row['days_ago'])->setTimeFromTimeString($row['time']);
            $day = $date->format('ymd');
            $counter[$day] = ($counter[$day] ?? 0) + 1;

            $total = 0;
            $cost = 0;
            $lines = [];

            foreach ($row['items'] as $item) {
                $product = $products[$item['product']];
                $subtotal = $product->sell_price * $item['quantity'];
                $total += $subtotal;
                $cost += $product->cost_price * $item['quantity'];
                $lines[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $item['quantity'],
                    'price' => $product->sell_price,
                    'cost_price' => $product->cost_price,
                    'subtotal' => $subtotal,
                ];
            }

            $transaction = new Transaction([
                'code' => 'TRX-'.$day.'-'.str_pad((string) $counter[$day], 4, '0', STR_PAD_LEFT),
                'user_id' => $user->id,
                'payment_method' => $row['payment_method'],
                'customer_name' => $row['customer_name'],
                'total' => $total,
                'total_cost' => $cost,
            ]);
            $transaction->created_at = $date;
            $transaction->updated_at = $date;
            $transaction->save();

            $transaction->items()->createMany($lines);
        }
    }
}

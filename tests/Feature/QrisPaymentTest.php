<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QrisPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_qris_can_be_selected_to_checkout_and_filtered_in_reports(): void
    {
        $user = User::create([
            'name' => 'Pemilik',
            'email' => 'owner@example.test',
            'password' => 'password',
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();

        $category = Category::create(['name' => 'Minuman']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Air Mineral',
            'stock' => 5,
            'min_stock' => 1,
            'cost_price' => 3000,
            'sell_price' => 5000,
        ]);

        $this->actingAs($user)
            ->get(route('pos.index'))
            ->assertOk()
            ->assertSee('data-method="qris"', false);

        $checkout = $this->postJson(route('pos.checkout'), [
            'items' => [['product_id' => $product->id, 'quantity' => 2]],
            'payment_method' => Transaction::QRIS,
        ]);

        $checkout->assertOk()->assertJsonPath('method', 'QRIS');

        $this->assertDatabaseHas('transactions', [
            'payment_method' => Transaction::QRIS,
            'total' => 10000,
        ]);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 3,
        ]);

        $this->get(route('reports.index', ['range' => 'today', 'metode' => Transaction::QRIS]))
            ->assertOk()
            ->assertSee('Pendapatan QRIS')
            ->assertSee('QRIS')
            ->assertViewHas('method', Transaction::QRIS)
            ->assertViewHas('methodCounts', fn (array $counts) => $counts[Transaction::QRIS] === 1);
    }

    public function test_duplicate_product_lines_keep_their_distinct_price_types(): void
    {
        $user = User::create([
            'name' => 'Pemilik',
            'email' => 'owner@example.test',
            'password' => 'password',
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();

        $category = Category::create(['name' => 'Minuman']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Air Mineral',
            'stock' => 10,
            'min_stock' => 1,
            'cost_price' => 3000,
            'sell_price' => 5000,
            'wholesale_cost_price' => 2500,
            'wholesale_price' => 4000,
        ]);

        $this->actingAs($user)
            ->postJson(route('pos.checkout'), [
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 2, 'price_type' => 'satuan'],
                    ['product_id' => $product->id, 'quantity' => 3, 'price_type' => 'grosir'],
                ],
                'payment_method' => Transaction::CASH,
            ])
            ->assertOk()
            ->assertJsonPath('total', 22000);

        $transaction = Transaction::with('items')->firstOrFail();
        $this->assertCount(2, $transaction->items);
        $this->assertSame([10000, 12000], $transaction->items->pluck('subtotal')->all());
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 5]);
    }
}

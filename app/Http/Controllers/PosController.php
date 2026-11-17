<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Services\CheckoutService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class PosController extends Controller
{
    public function index(): View
    {
        $categories = Category::whereHas('products')->orderBy('name')->get(['id', 'name']);

        $products = Product::orderBy('name')->get()->map(fn (Product $p) => [
            'id' => $p->id,
            'name' => $p->name,
            'category_id' => $p->category_id,
            'price' => $p->sell_price,
            'wholesale_price' => $p->wholesale_price,
            'stock' => $p->stock,
            'photo' => $p->photo_url,
            'low' => $p->is_low_stock,
        ]);

        return view('pos.index', compact('categories', 'products'));
    }

    public function checkout(CheckoutRequest $request, CheckoutService $checkout): JsonResponse
    {
        $transaction = $checkout->process(
            $request->user(),
            $request->validated('items'),
            $request->validated('payment_method'),
            $request->validated('customer_name'),
        );

        // Kirim stok terbaru agar katalog di layar ikut diperbarui.
        $stocks = Product::whereIn('id', $transaction->items->pluck('product_id'))
            ->pluck('stock', 'id');

        return response()->json([
            'message' => 'Transaksi tersimpan.',
            'id' => $transaction->id,
            'code' => $transaction->code,
            'total' => $transaction->total,
            'method' => $transaction->method_label,
            'stocks' => $stocks,
            'cancel_url' => route('pos.cancel', $transaction, false),
        ]);
    }

    public function cancel(Transaction $transaction, CheckoutService $checkout): JsonResponse
    {
        $stocks = $checkout->cancel($transaction);

        return response()->json([
            'message' => 'Transaksi dibatalkan.',
            'stocks' => $stocks,
        ]);
    }
}

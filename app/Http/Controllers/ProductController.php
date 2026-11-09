<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::with('category')->orderBy('name');

        if ($search = trim((string) $request->query('q'))) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($categoryId = $request->query('category')) {
            $query->where('category_id', $categoryId);
        }

        if ($request->boolean('low')) {
            $query->lowStock();
        }

        $products = $query->get();

        return view('products.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
            'totalStock' => $products->sum('stock'),
            'totalCapital' => $products->sum(fn (Product $p) => $p->cost_price * $p->stock),
            'totalPotential' => $products->sum(fn (Product $p) => $p->potential_profit),
        ]);
    }

    public function create(): View
    {
        return view('products.create', [
            'product' => new Product(['stock' => 0, 'min_stock' => 5]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $this->payload($request);

        Product::create($data);

        return redirect()->route('products.index')->with('success', "Produk {$data['name']} ditambahkan.");
    }

    public function edit(Product $product): View
    {
        return view('products.edit', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $data = $this->payload($request, $product);

        $product->update($data);

        return redirect()->route('products.index')->with('success', "Produk {$product->name} diperbarui.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->photo) {
            Storage::disk('public')->delete($product->photo);
        }

        $name = $product->name;
        $product->delete(); // riwayat transaksi tetap aman: nama & harga sudah tersalin di transaction_items

        return redirect()->route('products.index')->with('success', "Produk {$name} dihapus.");
    }

    /**
     * Menyiapkan data produk dari form: membuat kategori baru bila diisi dan menyimpan foto.
     */
    private function payload(StoreProductRequest $request, ?Product $product = null): array
    {
        $data = $request->safe()->except(['new_category', 'photo']);

        if ($newCategory = trim((string) $request->input('new_category'))) {
            $data['category_id'] = Category::firstOrCreate(['name' => $newCategory])->id;
        }

        if ($request->hasFile('photo')) {
            if ($product?->photo) {
                Storage::disk('public')->delete($product->photo);
            }
            $data['photo'] = $request->file('photo')->store('products', 'public');
        }

        return $data;
    }
}

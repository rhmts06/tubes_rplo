<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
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
            $this->deletePhotoAssets($product->photo);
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
        $data = $request->safe()->except(['new_category', 'photo', 'cropped_photo', 'crop_zoom', 'crop_x', 'crop_y']);

        if ($newCategory = trim((string) $request->input('new_category'))) {
            $data['category_id'] = Category::firstOrCreate(['name' => $newCategory])->id;
        }

        $disk = Storage::disk('public');
        $croppedPhoto = (string) $request->input('cropped_photo', '');

        if (preg_match('/^data:image\/(png|jpeg|jpg|webp);base64,(.+)$/i', $croppedPhoto, $matches)) {
            $binary = base64_decode($matches[2], true);
            if ($binary !== false) {
                $newBase = (string) Str::ulid();
                $ext = strtolower($matches[1]) === 'jpeg' ? 'jpg' : strtolower($matches[1]);
                $filename = "products/{$newBase}.{$ext}";

                // Simpan file asli (original) agar foto bisa diatur ulang ukurannya kapan saja tanpa upload ulang.
                if ($request->hasFile('photo')) {
                    $origFile = $request->file('photo');
                    $origExt = strtolower($origFile->getClientOriginalExtension() ?: 'jpg');
                    if (! in_array($origExt, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                        $origExt = 'jpg';
                    }
                    $disk->putFileAs('products/originals', $origFile, "{$newBase}.{$origExt}");
                } elseif ($product?->photo) {
                    $oldBase = pathinfo($product->photo, PATHINFO_FILENAME);
                    $existingOriginal = $this->findOriginalPath($oldBase);
                    if ($existingOriginal) {
                        $origExt = pathinfo($existingOriginal, PATHINFO_EXTENSION);
                        $disk->copy($existingOriginal, "products/originals/{$newBase}.{$origExt}");
                    } elseif ($disk->exists($product->photo)) {
                        $origExt = pathinfo($product->photo, PATHINFO_EXTENSION) ?: 'jpg';
                        $disk->copy($product->photo, "products/originals/{$newBase}.{$origExt}");
                    }
                }

                // Simpan hasil penyesuaian frame kasir (4:3) dan metadata posisinya.
                $disk->put($filename, $binary);
                $disk->put("products/meta/{$newBase}.json", json_encode([
                    'zoom' => (int) $request->input('crop_zoom', 100),
                    'x' => (float) $request->input('crop_x', 0),
                    'y' => (float) $request->input('crop_y', 0),
                ]));

                if ($product?->photo) {
                    $this->deletePhotoAssets($product->photo);
                }

                $data['photo'] = $filename;

                return $data;
            }
        }

        if ($request->hasFile('photo')) {
            if ($product?->photo) {
                $this->deletePhotoAssets($product->photo);
            }
            $newBase = (string) Str::ulid();
            $origFile = $request->file('photo');
            $origExt = strtolower($origFile->getClientOriginalExtension() ?: 'jpg');
            if (! in_array($origExt, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                $origExt = 'jpg';
            }
            $disk->putFileAs('products/originals', $origFile, "{$newBase}.{$origExt}");
            $data['photo'] = $origFile->storeAs('products', "{$newBase}.{$origExt}", 'public');
        }

        return $data;
    }

    private function findOriginalPath(string $baseName): ?string
    {
        $disk = Storage::disk('public');
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $candidate = "products/originals/{$baseName}.{$ext}";
            if ($disk->exists($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    private function deletePhotoAssets(string $photoPath): void
    {
        $disk = Storage::disk('public');
        $disk->delete($photoPath);

        $baseName = pathinfo($photoPath, PATHINFO_FILENAME);
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $disk->delete("products/originals/{$baseName}.{$ext}");
        }
        $disk->delete("products/meta/{$baseName}.json");
    }
}

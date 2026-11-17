<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'photo',
        'stock',
        'min_stock',
        'cost_price',
        'sell_price',
        'wholesale_cost_price',
        'wholesale_price',
    ];

    protected function casts(): array
    {
        return [
            'stock' => 'integer',
            'min_stock' => 'integer',
            'cost_price' => 'integer',
            'sell_price' => 'integer',
            'wholesale_cost_price' => 'integer',
            'wholesale_price' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** URL foto produk, atau null bila belum ada foto. */
    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? '/storage/' . ltrim($this->photo, '/') : null;
    }

    /**
     * Sumber gambar (Data URI) untuk editor ukuran foto pada halaman form produk.
     * Mengutamakan file asli (original) agar foto yang sudah disimpan tetap bisa diatur ulang ukurannya secara utuh.
     */
    public function getEditorPhotoSrcAttribute(): ?string
    {
        if (! $this->photo) {
            return null;
        }

        $disk = Storage::disk('public');
        $baseName = pathinfo($this->photo, PATHINFO_FILENAME);

        $sourcePath = null;
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $candidate = "products/originals/{$baseName}.{$ext}";
            if ($disk->exists($candidate)) {
                $sourcePath = $candidate;
                break;
            }
        }

        if (! $sourcePath && $disk->exists($this->photo)) {
            $sourcePath = $this->photo;
        }

        if (! $sourcePath) {
            return $this->photo_url;
        }

        $binary = $disk->get($sourcePath);
        $ext = strtolower(pathinfo($sourcePath, PATHINFO_EXTENSION));
        $mime = match ($ext) {
            'png' => 'image/png',
            'webp' => 'image/webp',
            default => 'image/jpeg',
        };

        return 'data:' . $mime . ';base64,' . base64_encode($binary);
    }

    /** Metadata posisi & ukuran terakhir pada frame kasir. */
    public function getPhotoCropMetaAttribute(): array
    {
        $default = ['zoom' => 100, 'x' => 0, 'y' => 0];
        if (! $this->photo) {
            return $default;
        }

        $disk = Storage::disk('public');
        $baseName = pathinfo($this->photo, PATHINFO_FILENAME);
        $metaPath = "products/meta/{$baseName}.json";

        if (! $disk->exists($metaPath)) {
            return $default;
        }

        $decoded = json_decode((string) $disk->get($metaPath), true);
        if (! is_array($decoded)) {
            return $default;
        }

        return [
            'zoom' => isset($decoded['zoom']) ? (int) $decoded['zoom'] : 100,
            'x' => isset($decoded['x']) ? (float) $decoded['x'] : 0,
            'y' => isset($decoded['y']) ? (float) $decoded['y'] : 0,
        ];
    }

    /** Keuntungan per satuan = harga jual satuan - harga modal satuan. */
    public function getProfitPerUnitAttribute(): int
    {
        return $this->sell_price - $this->cost_price;
    }

    /** Keuntungan per grosir = harga jual grosir - harga modal grosir. */
    public function getWholesaleProfitAttribute(): ?int
    {
        if (is_null($this->wholesale_price)) {
            return null;
        }

        $modalGrosir = ! is_null($this->wholesale_cost_price) ? $this->wholesale_cost_price : $this->cost_price;

        return $this->wholesale_price - $modalGrosir;
    }

    /** Potensi keuntungan = (harga jual - harga modal) x stok. */
    public function getPotentialProfitAttribute(): int
    {
        return $this->profit_per_unit * $this->stock;
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->stock <= $this->min_stock;
    }

    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereColumn('stock', '<=', 'min_stock');
    }
}

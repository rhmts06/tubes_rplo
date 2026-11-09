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
    ];

    protected function casts(): array
    {
        return [
            'stock' => 'integer',
            'min_stock' => 'integer',
            'cost_price' => 'integer',
            'sell_price' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** URL foto produk, atau null bila belum ada foto. */
    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? Storage::disk('public')->url($this->photo) : null;
    }

    /** Keuntungan per satuan = harga jual - harga modal. */
    public function getProfitPerUnitAttribute(): int
    {
        return $this->sell_price - $this->cost_price;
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

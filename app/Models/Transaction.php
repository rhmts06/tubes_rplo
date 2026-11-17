<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    public const CASH = 'tunai';
    public const DEBT = 'utang';
    public const QRIS = 'qris';

    public const METHODS = [
        self::CASH => 'Tunai',
        self::DEBT => 'Utang',
        self::QRIS => 'QRIS',
    ];

    protected $fillable = [
        'code',
        'user_id',
        'payment_method',
        'customer_name',
        'total',
        'total_cost',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'integer',
            'total_cost' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function getMethodLabelAttribute(): string
    {
        return self::METHODS[$this->payment_method] ?? $this->payment_method;
    }

    public function getProfitAttribute(): int
    {
        return $this->total - $this->total_cost;
    }
}

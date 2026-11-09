<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'store_name',
        'store_address',
        'store_phone',
        'email',
        'password',
    ];

    public function getStoreAddressAttribute(?string $value): string
    {
        return $value ?: 'Jl. Ahmad Yani No. 88';
    }

    public function getStorePhoneAttribute(?string $value): string
    {
        return $value ?: '0812-3456-7890';
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}

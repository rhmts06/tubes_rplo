<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Data contoh WarungKu: satu akun toko, katalog produk, dan riwayat transaksi 14 hari.
     * Login: warung@warungku.test / password
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'warung@warungku.test'],
            [
                'name' => 'Pemilik Warung',
                'store_name' => 'Warung Berkah',
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        $this->call([
            ProductSeeder::class,
            TransactionSeeder::class,
        ]);
    }
}

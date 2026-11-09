<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $rows = json_decode(file_get_contents(database_path('seeders/data/products.json')), true);

        foreach ($rows as $row) {
            $category = Category::firstOrCreate(['name' => $row['category']]);

            Product::updateOrCreate(
                ['name' => $row['name']],
                [
                    'category_id' => $category->id,
                    'stock' => $row['stock'],
                    'min_stock' => $row['min_stock'],
                    'cost_price' => $row['cost_price'],
                    'sell_price' => $row['sell_price'],
                ]
            );
        }
    }
}

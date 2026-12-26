<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductPhotoValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_invalid_cropped_photo_is_reported_as_validation_error(): void
    {
        $user = User::create([
            'name' => 'Pemilik',
            'email' => 'owner@example.test',
            'password' => 'password',
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();
        $category = Category::create(['name' => 'Minuman']);

        foreach ([
            'data:image/png;base64,not-valid-base64!',
            'data:image/gif;base64,R0lGODlh',
        ] as $croppedPhoto) {
            $this->actingAs($user)
                ->post(route('products.store'), [
                    'name' => 'Air Mineral',
                    'category_id' => $category->id,
                    'stock' => 10,
                    'min_stock' => 1,
                    'cost_price' => 3000,
                    'sell_price' => 5000,
                    'cropped_photo' => $croppedPhoto,
                ])
                ->assertSessionHasErrors('cropped_photo');
        }
    }
}

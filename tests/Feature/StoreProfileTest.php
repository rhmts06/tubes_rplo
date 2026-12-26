<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_profile_shows_store_information_and_links_to_edit_form(): void
    {
        $user = User::create([
            'name' => 'Matos',
            'email' => 'owner@example.test',
            'password' => 'password',
            'store_name' => 'Warung Berkah',
            'store_address' => 'Jl. Ahmad Yani No. 88',
            'store_phone' => '0812-3456-7890',
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();

        $this->actingAs($user)
            ->get(route('store.show'))
            ->assertOk()
            ->assertSee('Warung Berkah')
            ->assertSee('Matos')
            ->assertSee('Jl. Ahmad Yani No. 88')
            ->assertSee('0812-3456-7890')
            ->assertSee('owner@example.test')
            ->assertSee(route('store.show'))
            ->assertSee(route('store.edit'));

        $this->get(route('store.edit'))
            ->assertOk()
            ->assertSee('Nama Warung')
            ->assertSee('Simpan Perubahan');
    }

    public function test_owner_can_edit_store_information_from_profile(): void
    {
        $user = User::create([
            'name' => 'Pemilik',
            'email' => 'owner@example.test',
            'password' => 'password',
            'store_name' => 'Warung Lama',
            'store_address' => 'Alamat Lama',
            'store_phone' => '081200000000',
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();

        $this->actingAs($user)
            ->put(route('store.update'), [
                'store_name' => 'Warung Baru',
                'name' => 'Pemilik Baru',
                'store_address' => 'Alamat Baru',
                'store_phone' => '081234567890',
            ])
            ->assertRedirect(route('store.show'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'store_name' => 'Warung Baru',
            'name' => 'Pemilik Baru',
            'store_address' => 'Alamat Baru',
            'store_phone' => '081234567890',
        ]);
    }

    public function test_empty_store_contact_fields_show_empty_state_labels(): void
    {
        $user = User::create([
            'name' => 'Matos',
            'email' => 'owner@example.test',
            'password' => 'password',
            'store_name' => 'Warung Berkah',
            'store_address' => null,
            'store_phone' => null,
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();

        $this->actingAs($user)
            ->get(route('store.show'))
            ->assertOk()
            ->assertSee('Belum diisi')
            ->assertDontSee('Jl. Ahmad Yani No. 88')
            ->assertDontSee('0812-3456-7890');

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Alamat belum diisi')
            ->assertSee('No. HP belum diisi');
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\CarSeeder;
use Tests\DatabaseTestCase;

class LajuPagesTest extends DatabaseTestCase
{
    public function test_home_and_catalog_render_with_local_assets(): void
    {
        $this->seed(CategorySeeder::class);
        $this->seed(CarSeeder::class);

        $this->get('/')->assertOk()->assertSee('Rencanakan perjalanan')
            ->assertSee('manifest.webmanifest')->assertSee('Toyota Avanza');
        $this->get('/cars')->assertOk()->assertSee('Temukan mobil');
        $this->assertFileExists(public_path('sw.js'));
        $this->assertFileExists(public_path('assets/icons/icon-192.png'));
    }

    public function test_customer_can_update_profile(): void
    {
        $user = User::factory()->create(['role' => 'customer', 'phone' => '081234567890']);
        $this->actingAs($user)->get('/profile')->assertOk()->assertSee('Profil saya');
        $this->actingAs($user)->patch('/profile', [
            'name' => 'Andi Pratama',
            'email' => $user->email,
            'phone' => '081234567891',
        ])->assertRedirect(route('profile.show'));
        $this->assertSame('Andi Pratama', $user->fresh()->name);
    }
}


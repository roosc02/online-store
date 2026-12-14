<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    // Un usuario sin autenticación no puede consultar usuarios.
    public function test_users_endpoint_rejects_unauthenticated_requests(): void
    {
        $this->getJson('/api/users')
            ->assertStatus(401);
    }

    // Un usuario normal no puede acceder a las funciones administrativas.
    public function test_regular_user_cannot_access_admin_users_endpoint(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $this->getJson('/api/users')
            ->assertStatus(403);
    }

    // Un administrador sí puede consultar los usuarios.
    public function test_admin_can_access_users_endpoint(): void
    {
        $user = User::factory()->create();

        $user->forceFill([
            'is_admin' => true
        ])->save();

        Sanctum::actingAs($user);

        $this->getJson('/api/users')
            ->assertStatus(200);
    }

    // Un usuario autenticado puede consultar el catálogo.
    public function test_authenticated_user_can_list_products(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        Product::create([
            'name' => 'TV',
            'description' => 'Televisor de prueba',
            'price' => 500,
            'image' => 'tv.jpg'
        ]);

        $this->getJson('/api/products')
            ->assertStatus(200)
            ->assertJsonFragment([
                'name' => 'TV',
                'price' => 500
            ]);
    }
}
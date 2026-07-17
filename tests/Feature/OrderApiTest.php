<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_order_successfully(): void
    {
        $product = Product::factory()->create([
            'inventory' => 10,
            'price' => 100000,
            'is_active' => true,
        ]);

        $payload = [
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 2,
                ]
            ]
        ];

        $response = $this->postJson('/api/orders', $payload);

        $response
            ->assertCreated()
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseHas('orders', [
            'status' => 'SUCCESS',
        ]);

        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'inventory' => 8,
        ]);
    }

    public function test_order_fails_when_inventory_is_insufficient(): void
    {
        $product = Product::factory()->create([
            'inventory' => 1,
            'price' => 100000,
            'is_active' => true,
        ]);

        $payload = [
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 5,
                ]
            ]
        ];

        $response = $this->postJson('/api/orders', $payload);

        $response
            ->assertStatus(409)
            ->assertJson([
                'success' => false,
            ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'inventory' => 1,
        ]);
    }

    public function test_inventory_never_becomes_negative(): void
    {
        $product = Product::factory()->create([
            'inventory' => 1,
            'price' => 100000,
            'is_active' => true,
        ]);

        $payload = [
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 2,
                ]
            ]
        ];

        $this->postJson('/api/orders', $payload);

        $product->refresh();

        $this->assertGreaterThanOrEqual(0, $product->inventory);
    }
}
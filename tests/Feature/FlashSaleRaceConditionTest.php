<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FlashSaleRaceConditionTest extends TestCase
{
    use RefreshDatabase;

    public function test_flash_sale_inventory_is_never_negative(): void
    {
        $product = Product::factory()->create([
            'inventory' => 5,
            'price' => 100000,
            'is_active' => true,
        ]);

        $successCount = 0;
        $failedCount = 0;

        // Simulate 20 purchase attempts
        for ($i = 0; $i < 20; $i++) {

            $response = $this->postJson('/api/orders', [
                'items' => [
                    [
                        'product_id' => $product->id,
                        'quantity' => 1,
                    ]
                ]
            ]);

            if ($response->status() === 201) {
                $successCount++;
            } else {
                $failedCount++;
            }
        }

        $product->refresh();

        // Inventory must never be negative
        $this->assertGreaterThanOrEqual(0, $product->inventory);

        // All stock must be sold
        $this->assertEquals(0, $product->inventory);

        // Only 5 orders can succeed
        $this->assertEquals(5, $successCount);

        // Remaining orders must fail
        $this->assertEquals(15, $failedCount);
    }
}
<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Location;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_sku_is_stored_in_uppercase(): void
    {
        $product = Product::factory()->create([
            'sku' => 'gpu-rtx4070-12g',
        ]);

        $this->assertEquals('GPU-RTX4070-12G', $product->sku);
    }

    public function test_product_belongs_to_category_and_location(): void
    {
        $category = Category::factory()->create(['name' => 'Procesadores']);
        $location = Location::factory()->create(['code' => 'A-01']);

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'location_id' => $location->id,
        ]);

        $this->assertTrue($product->category->is($category));
        $this->assertTrue($product->location->is($location));
    }

    public function test_product_stock_state_helpers(): void
    {
        $product = Product::factory()->create([
            'stock' => 3,
            'minimum_stock' => 5,
        ]);

        $this->assertTrue($product->isLowStock());
        $this->assertFalse($product->isOutOfStock());
        $this->assertFalse($product->canBeDeactivated());

        $product->stock = 0;
        $this->assertTrue($product->isOutOfStock());
        $this->assertTrue($product->canBeDeactivated());
    }

    public function test_stock_movement_relationships(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        $movement = StockMovement::factory()->create([
            'product_id' => $product->id,
            'user_id' => $user->id,
            'quantity' => 5,
            'stock_before' => 0,
            'stock_after' => 5,
        ]);

        $this->assertTrue($movement->product->is($product));
        $this->assertTrue($movement->user->is($user));
    }
}

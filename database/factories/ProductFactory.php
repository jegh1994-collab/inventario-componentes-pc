<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Location;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'sku' => strtoupper(fake()->unique()->bothify('???-###')),
            'name' => fake()->words(3, true),
            'brand' => fake()->company(),
            'model' => strtoupper(fake()->bothify('MOD-####')),
            'category_id' => Category::factory(),
            'location_id' => Location::factory(),
            'description' => fake()->paragraph(),
            'stock' => 0,
            'minimum_stock' => fake()->numberBetween(2, 10),
            'is_active' => true,
        ];
    }

    public function withStock(int $stock): static
    {
        return $this->state(fn () => ['stock' => $stock]);
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}

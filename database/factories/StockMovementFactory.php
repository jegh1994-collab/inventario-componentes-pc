<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class StockMovementFactory extends Factory
{
    protected $model = StockMovement::class;

    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'user_id' => User::factory(),
            'type' => 'entry',
            'quantity' => 10,
            'stock_before' => 0,
            'stock_after' => 10,
            'reason' => 'Inventario inicial',
            'reference' => 'REF-' . fake()->numerify('####'),
            'operation_uuid' => (string) Str::uuid(),
            'created_at' => now(),
        ];
    }
}

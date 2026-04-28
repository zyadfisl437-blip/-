<?php

namespace Database\Factories;

use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderItem>
 */
class OrderItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $qty = fake()->numberBetween(1, 5);
        $unit = fake()->randomFloat(2, 50, 5000);

        return [
            // order_id and product_id are usually set by the seeder / caller
            'product_id' => 1,
            'product_name' => fake()->words(3, true),
            'unit_price' => $unit,
            'quantity' => $qty,
            'line_total' => $unit * $qty,
        ];
    }
}

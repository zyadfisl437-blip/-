<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 100, 10000);
        $shipping = fake()->randomFloat(2, 0, 150);

        return [
            'user_id' => User::factory(),
            'number' => 'ORD-'.strtoupper(Str::random(10)),
            'status' => fake()->randomElement(['pending', 'paid', 'shipped', 'delivered', 'cancelled']),
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $subtotal + $shipping,
            'payment_method' => fake()->randomElement(['cod', 'card']),
            'payment_status' => fake()->randomElement(['unpaid', 'paid']),
            'shipping_address' => [
                'full_name' => fake()->name(),
                'phone' => fake()->phoneNumber(),
                'city' => fake()->city(),
                'address' => fake()->streetAddress(),
            ],
            'notes' => fake()->optional()->sentence(),
        ];
    }
}

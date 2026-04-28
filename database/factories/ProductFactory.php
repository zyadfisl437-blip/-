<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $price = fake()->randomFloat(2, 50, 5000);
        $compareAt = fake()->boolean(35) ? $price + fake()->randomFloat(2, 20, 500) : null;

        return [
            'category_id' => Category::factory(),
            'name' => fake()->unique()->words(3, true),
            'slug' => fake()->unique()->slug(3),
            'description' => fake()->optional()->paragraph(),
            'price' => $price,
            'compare_at_price' => $compareAt,
            'stock' => fake()->numberBetween(0, 200),
            'sku' => fake()->boolean(60) ? fake()->unique()->bothify('SKU-#####') : null,
            'image_path' => 'https://picsum.photos/seed/'.fake()->unique()->randomNumber(5).'/600/600',
            'is_active' => true,
            'is_featured' => fake()->boolean(20),
            'sold_count' => fake()->numberBetween(0, 500),
        ];
    }
}

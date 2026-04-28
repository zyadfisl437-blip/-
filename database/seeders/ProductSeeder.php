<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::query()->get();

        if ($categories->isEmpty()) {
            $this->call(CategorySeeder::class);
            $categories = Category::query()->get();
        }

        // Generate at least 50 products
        Product::factory()
            ->count(50)
            ->state(function () use ($categories) {
                $name = fake()->unique()->words(3, true);
                $slug = Str::slug($name).'-'.fake()->unique()->numberBetween(1000, 9999);

                return [
                    'category_id' => $categories->random()->id,
                    'name' => $name,
                    'slug' => $slug,
                    'is_active' => true,
                ];
            })
            ->create();
    }
}


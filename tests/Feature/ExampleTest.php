<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $category = Category::factory()->create([
            'name' => 'الملابس',
            'slug' => 'fashion',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'منتج تجريبي',
            'slug' => 'sample-product',
            'is_active' => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke(Request $request)
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $bestSelling = Product::query()
            ->where('is_active', true)
            ->orderByDesc('sold_count')
            ->with('category')
            ->limit(12)
            ->get();

        $tabs = $categories->take(5);
        $tabProducts = $tabs->mapWithKeys(function (Category $category) {
            $products = Product::query()
                ->where('is_active', true)
                ->where('category_id', $category->id)
                ->orderByDesc('sold_count')
                ->limit(8)
                ->get();

            return [$category->id => $products];
        });

        return view('store.home', [
            'categories' => $categories,
            'bestSelling' => $bestSelling,
            'tabs' => $tabs,
            'tabProducts' => $tabProducts,
        ]);
    }
}


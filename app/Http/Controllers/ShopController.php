<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $query = Product::query()
            ->where('is_active', true)
            ->with('category')
            ->orderByDesc('created_at');

        $categorySlug = $request->string('category')->toString();
        if ($categorySlug !== '') {
            $category = Category::query()
                ->where('slug', $categorySlug)
                ->where('is_active', true)
                ->first();

            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        $search = trim((string) $request->get('q', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $query->paginate(12)->withQueryString();

        return view('store.shop', [
            'categories' => $categories,
            'products' => $products,
            'search' => $search,
            'categorySlug' => $categorySlug,
        ]);
    }
}


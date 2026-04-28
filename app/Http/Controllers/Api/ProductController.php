<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()
            ->where('is_active', true)
            ->with('category:id,name,slug')
            ->orderByDesc('created_at');

        if ($request->filled('category')) {
            $category = (string) $request->get('category');
            $query->whereHas('category', fn ($q) => $q->where('slug', $category));
        }

        if ($request->filled('q')) {
            $term = trim((string) $request->get('q'));
            $query->where('name', 'like', "%{$term}%");
        }

        $products = $query->paginate(12)->withQueryString();

        return response()->json($products);
    }

    public function show(Product $product)
    {
        $product->load('category');

        abort_unless($product->is_active, 404);

        return response()->json([
            'data' => $product,
        ]);
    }
}


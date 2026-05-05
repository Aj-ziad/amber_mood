<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class StorefrontController extends Controller
{
    /**
     * Homepage with hero, trust badges, and category product sections.
     */
    public function index()
    {
        // Products grouped by product_type for category sections
        $parfums    = Product::where('is_active', true)
                        ->where(function ($q) {
                            $q->where('product_type', 'parfum')
                              ->orWhere('product_type', 'fragrance');
                        })
                        ->with('primaryImage', 'category')
                        ->latest()
                        ->take(12)
                        ->get();

        $skincare   = Product::where('is_active', true)
                        ->where(function ($q) {
                            $q->where('product_type', '')
                              ->orWhereNull('product_type');
                        })
                        ->with('primaryImage', 'category')
                        ->latest()
                        ->take(12)
                        ->get();

        $makeup     = Product::where('is_active', true)
                        ->where('product_type', 'makeup')
                        ->with('primaryImage', 'category')
                        ->latest()
                        ->take(12)
                        ->get();

        $nouveautes = Product::where('is_active', true)
                        ->with('primaryImage', 'category')
                        ->latest()
                        ->take(16)
                        ->get();

        // Legacy data for existing views that may still reference them
        $categories = Category::where('is_active', true)
            ->with(['products' => function ($q) {
                $q->where('is_active', true)->with('primaryImage')->take(8);
            }])
            ->get()
            ->filter(fn($cat) => $cat->products->count() > 0);

        $featuredProducts = $nouveautes;

        $brands = Product::where('is_active', true)
            ->distinct()
            ->pluck('vendor')
            ->filter()
            ->take(12);

        return view('storefront.index', compact(
            'categories', 'featuredProducts', 'brands',
            'parfums', 'skincare', 'makeup', 'nouveautes'
        ));
    }

    /**
     * Product detail page.
     */
    public function show(Product $product)
    {
        $product->load('images', 'category');

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->with('primaryImage')
            ->take(4)
            ->get();

        return view('storefront.show', compact('product', 'relatedProducts'));
    }

    /**
     * Category page - show all products in a category.
     */
    public function category(Category $category)
    {
        $products = $category->products()
            ->where('is_active', true)
            ->with('primaryImage')
            ->paginate(12);

        return view('storefront.category', compact('category', 'products'));
    }

    /**
     * All products page.
     */
    public function allProducts(Request $request)
    {
        $query = Product::where('is_active', true)->with('primaryImage');

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('vendor', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
                case 'name':
                    $query->orderBy('name', 'asc');
                    break;
                default:
                    $query->latest();
            }
        } else {
            $query->latest();
        }

        $products = $query->paginate(16);
        $categories = Category::withCount('products')->get();

        return view('storefront.products', compact('products', 'categories'));
    }
}

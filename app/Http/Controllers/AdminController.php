<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Admin dashboard overview.
     */
    public function index()
    {
        $stats = [
            'products' => Product::count(),
            'categories' => Category::count(),
            'orders' => Order::count(),
            'revenue' => Order::where('status', '!=', 'cancelled')->sum('total'),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'customers' => User::count(),
        ];

        $recentOrders = Order::with('items.product')
            ->latest()
            ->take(10)
            ->get();

        $topProducts = Product::withCount('images')
            ->with('primaryImage', 'category')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'topProducts'));
    }

    /**
     * List all products.
     */
    public function products(Request $request)
    {
        $query = Product::with('primaryImage', 'category');

        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $products = $query->latest()->paginate(20);
        return view('admin.products', compact('products'));
    }

    /**
     * Edit product form.
     */
    public function editProduct(Product $product)
    {
        $product->load('images', 'category');
        $categories = Category::all();
        return view('admin.product-edit', compact('product', 'categories'));
    }

    /**
     * Update product.
     */
    public function updateProduct(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $product->update($request->only([
            'name', 'price', 'stock', 'description', 'vendor',
            'product_type', 'is_active', 'category_id',
        ]));

        return redirect()->route('admin.products')->with('success', 'Produit mis à jour!');
    }

    /**
     * List all orders.
     */
    public function orders(Request $request)
    {
        $query = Order::with('items.product');

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate(20);
        return view('admin.orders', compact('orders'));
    }

    /**
     * Show order detail.
     */
    public function orderDetail(Order $order)
    {
        $order->load('items.product.primaryImage');
        return view('admin.order-detail', compact('order'));
    }

    /**
     * Update order status.
     */
    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate(['status' => 'required|in:pending,processing,shipped,delivered,cancelled']);
        $order->update(['status' => $request->status]);
        return back()->with('success', 'Statut de la commande mis à jour!');
    }

    /**
     * List all categories.
     */
    public function categories()
    {
        $categories = Category::withCount('products')->get();
        return view('admin.categories', compact('categories'));
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    public function index()
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $totalProducts = Product::count();
        $recentOrders = Order::with('user')->latest()->limit(10)->get();

        return view('admin.dashboard', compact('totalOrders', 'pendingOrders', 'totalProducts', 'recentOrders'));
    }

    public function products()
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $products = Product::latest()->paginate(20);
        return view('admin.products', compact('products'));
    }

    public function createProduct()
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        return view('admin.product_form');
    }

    public function storeProduct(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category' => 'required|string',
        ]);

        $data = $request->except('image');
        
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.products')->with('success', 'Product created successfully!');
    }

    public function editProduct(Product $product)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        return view('admin.product_form', compact('product'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category' => 'required|string',
        ]);

        $data = $request->except('image');
        
        if ($request->hasFile('image')) {
            // Delete old image
            if ($product->image) {
                \Storage::delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products')->with('success', 'Product updated successfully!');
    }

    public function deleteProduct(Product $product)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        if ($product->image) {
            \Storage::delete($product->image);
        }
        
        $product->delete();

        return redirect()->route('admin.products')->with('success', 'Product deleted successfully!');
    }

    public function orders()
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $orders = Order::with(['user', 'items.product', 'items.prescription'])->latest()->paginate(20);
        return view('admin.orders', compact('orders'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,confirmed,shipped,delivered',
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->route('admin.orders')->with('success', 'Order status updated!');
    }
}

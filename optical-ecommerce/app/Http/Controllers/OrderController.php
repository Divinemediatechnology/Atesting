<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Prescription;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('checkout', compact('cart', 'total'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
        ]);

        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $order = Order::create([
            'user_id' => Auth::id(),
            'total_price' => $total,
            'status' => 'pending',
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        foreach ($cart as $item) {
            $orderItem = OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'lens_type' => $item['lens_type'],
                'price' => $item['price'],
            ]);

            // Save prescription
            if (!empty($item['prescription'])) {
                Prescription::create([
                    'order_item_id' => $orderItem->id,
                    'right_sph' => $item['prescription']['right_sph'] ?? null,
                    'right_cyl' => $item['prescription']['right_cyl'] ?? null,
                    'right_axis' => $item['prescription']['right_axis'] ?? null,
                    'right_vision' => $item['prescription']['right_vision'] ?? null,
                    'left_sph' => $item['prescription']['left_sph'] ?? null,
                    'left_cyl' => $item['prescription']['left_cyl'] ?? null,
                    'left_axis' => $item['prescription']['left_axis'] ?? null,
                    'left_vision' => $item['prescription']['left_vision'] ?? null,
                    'add_value' => $item['prescription']['add_value'] ?? null,
                    'pd' => $item['prescription']['pd'] ?? null,
                ]);
            }
        }

        session()->forget('cart');

        return redirect()->route('orders.show', $order->id)->with('success', 'Order placed successfully!');
    }

    public function index()
    {
        $orders = Order::where('user_id', Auth::id())->latest()->paginate(10);
        return view('account', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        return view('order_detail', compact('order'));
    }
}

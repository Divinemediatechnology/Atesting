<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        return view('cart', compact('cart', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'lens_type' => 'required|in:single,bifocal,progressive',
            'quantity' => 'required|integer|min:1',
            
            // Prescription validation
            'right_sph' => 'nullable|numeric|min:-20|max:20',
            'right_cyl' => 'nullable|numeric|min:-6|max:6',
            'right_axis' => 'nullable|integer|min:0|max:180',
            'left_sph' => 'nullable|numeric|min:-20|max:20',
            'left_cyl' => 'nullable|numeric|min:-6|max:6',
            'left_axis' => 'nullable|integer|min:0|max:180',
        ]);

        $product = \App\Models\Product::findOrFail($request->product_id);
        
        $lensPrices = [
            'single' => 500,
            'bifocal' => 1000,
            'progressive' => 1500,
        ];
        
        $lensPrice = $lensPrices[$request->lens_type] ?? 0;
        $finalPrice = $product->price + $lensPrice;

        $cartItem = [
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_price' => $product->price,
            'product_image' => $product->image,
            'lens_type' => $request->lens_type,
            'lens_price' => $lensPrice,
            'price' => $finalPrice,
            'quantity' => $request->quantity,
            'prescription' => [
                'right_sph' => $request->right_sph,
                'right_cyl' => $request->right_cyl,
                'right_axis' => $request->right_axis,
                'right_vision' => $request->right_vision,
                'left_sph' => $request->left_sph,
                'left_cyl' => $request->left_cyl,
                'left_axis' => $request->left_axis,
                'left_vision' => $request->left_vision,
                'add_value' => $request->add_value,
                'pd' => $request->pd,
            ],
        ];

        $cart = session()->get('cart', []);
        $cart[] = $cartItem;
        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Product added to cart!');
    }

    public function remove($index)
    {
        $cart = session()->get('cart', []);
        
        if (isset($cart[$index])) {
            unset($cart[$index]);
            session()->put('cart', array_values($cart));
        }

        return redirect()->route('cart.index')->with('success', 'Item removed from cart!');
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Cart cleared!');
    }
}

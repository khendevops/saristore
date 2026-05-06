<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        return view('cart');
    }

    public function add(Request $request, Product $product)
    {
        if ($product->stock <= 0) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'This product is out of stock.'], 400);
            }
            return redirect()->back()->with('error', 'This product is out of stock.');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity']++;
        } else {
            $cart[$product->id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
                'image' => $product->image
            ];
        }

        session()->put('cart', $cart);

        $cartCount = array_sum(array_column($cart, 'quantity'));

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Product added to cart!',
                'cart_count' => $cartCount
            ]);
        }

        return redirect()->back()->with('success', 'Product added to cart!');
    }

    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            if ($request->get('action') === 'increase') {
                $cart[$id]['quantity']++;
            } elseif ($request->get('action') === 'decrease') {
                if ($cart[$id]['quantity'] > 1) {
                    $cart[$id]['quantity']--;
                } else {
                    unset($cart[$id]);
                }
            }
            session()->put('cart', $cart);
        }

        $cartCount = array_sum(array_column($cart, 'quantity'));
        $subtotal = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart));

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'cart_count' => $cartCount,
                'subtotal' => $subtotal,
                'item_count' => count($cart),
                'quantity' => isset($cart[$id]) ? $cart[$id]['quantity'] : 0,
                'item_removed' => !isset($cart[$id])
            ]);
        }

        return redirect()->back();
    }

    public function remove(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        $cartCount = array_sum(array_column($cart, 'quantity'));
        $subtotal = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart));

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Product removed from cart!',
                'cart_count' => $cartCount,
                'subtotal' => $subtotal,
                'item_count' => count($cart)
            ]);
        }

        return redirect()->back()->with('success', 'Product removed from cart!');
    }
}

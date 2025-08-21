<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    //
    public function addToCart($id)
    {
        $product = Product::findOrFail($id);

        if ($product->stock <= 0) {
            return redirect()->back()->with('error', 'Product out of stock!');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            if ($cart[$id]['quantity'] < $product->stock) {
                $cart[$id]['quantity']++;
            } else {
                return redirect()->back()->with('error', 'Not enough stock available!');
            }
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->selling_price,
                "image" => asset('storage/photos/products/' . $product->photo),
            ];
        }

        session()->put('cart', $cart);
        session()->flash('open_cart', true);

        return redirect()->back()->with('success', 'Product added to cart successfully!');
    }

    public function decreaseQuantity(Request $request)
    {
        $id = $request->id;
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            if ($cart[$id]['quantity'] > 1) {
                $cart[$id]['quantity']--;
                session()->put('cart', $cart);
            } else {
                unset($cart[$id]);
                session()->put('cart', $cart);
            }
        }
        // Set flash session to open cart
        session()->flash('open_cart', true);
        return redirect()->back()->with('success', 'Cart updated!');
    }

    public function remove(Request $request)
    {
        if ($request->id) {
            $cart = session()->get('cart', []);
            if (isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            session()->flash('open_cart', true);
            return redirect()->back()->with('success', 'Product removed successfully');
        }

        return redirect()->back()->with('error', 'Product not found in cart');
    }

    public function clear(Request $request)
    {
        session()->forget('cart');
        session()->flash('open_cart', true);
        return redirect()->back()->with('success', 'All items removed from cart');
    }
}

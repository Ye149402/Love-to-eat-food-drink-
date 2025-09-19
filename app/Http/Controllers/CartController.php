<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;

class CartController extends Controller
{
    // Show cart
    public function index(Request $request)
    {
        $cart = session()->get('cart', []);
        return view('frontend.ui.cartpage', compact('cart'));
    }

    // Add item to cart
    public function add(Request $request, $id)
    {
        $item = Item::findOrFail($id);
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['qty']++;
        } else {
            $cart[$id] = [
                "name" => $item->name,
                "price" => $item->price,
                "image" => $item->image,
                "qty" => 1
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', "{$item->name} added to cart!");
    }

    // Remove from cart
    public function remove($id)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->back()->with('success', 'Item removed!');
    }

    // Checkout page
    public function checkout(Request $request)
{
    $cart = session()->get('cart', []);

    if ($request->isMethod('post')) {
        $request->validate([
            'customer_name' => 'required|string',
            'customer_phone' => 'required|string',
            'customer_address' => 'required|string',
        ]);

        $grandTotal = 0;
        foreach ($cart as $c) {
            $grandTotal += $c['price'] * $c['qty'];
        }

        $order = Order::create([
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_address' => $request->customer_address,
            'total' => $grandTotal,
            'items' => $cart,
        ]);

        // clear cart
        session()->forget('cart');

        return redirect()->route('frontend.ui.homepage')->with('success', 'Order placed successfully! Your order ID is '.$order->id);
    }

    return view('frontend.ui.checkout', compact('cart'));
}
}

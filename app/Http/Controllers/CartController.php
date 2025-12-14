<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Add a item to the cart.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1',
        ]);

        // Set user_id to a static number (e.g., 1)
        $cart = Cart::create([
            'user_id' => 1, // Static user_id
            'item_id' => $validatedData['item_id'],
            'quantity' => $validatedData['quantity'],
        ]);

        return redirect()->route('cart.index')->with('success', 'item added to cart.');
    }

    /**
     * Display the cart items.
     */
    public function index()
    {
        $carts = Cart::with('item')->where('user_id', 1)->get(); // Static user_id
        return view('cart.index', compact('carts'));
    }

    /**
     * Remove a item from the cart.
     */
    public function destroy($id)
    {
        $cart = Cart::where('id', $id)->where('user_id', 1)->firstOrFail(); // Static user_id
        $cart->delete();

        return redirect()->route('cart.index')->with('success', 'item removed from cart.');
    }
}

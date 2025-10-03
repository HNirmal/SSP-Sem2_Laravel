<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Products;

class CartController extends Controller
{
    public function index()
    {
        // Get logged in MongoDB user
        $user = Auth::user();
        if (!$user) {
            return response('Not logged in!', 401);
        }

        // Find cart using MongoDB user's _id stored as a string in MySQL
        $cart = Cart::where('user_id', (string)$user->_id)->where('status', 'active')->first();
        $cartItems = [];
        if ($cart) {
            $items = $cart->items()->get();
            foreach ($items as $item) {
                // Always manually fetch product from MongoDB
                $product = Products::find($item->product_id);
                if ($product) {
                    $cartItems[] = [
                        'id' => $item->id,
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                        'product_name' => $product->product_name ?? '',
                        'price' => $product->price ?? '',
                        'image' => $product->image ?? '',
                        'brand_name' => $product->brand_name ?? '',
                        'specification' => $product->specification ?? '',
                    ];
                }
            }
        }
        // Always render the cart view, even if cart is empty
        return view('components.cart', ['items' => $cartItems]);
    }

    public function add($productId)
    {
        $user = Auth::user();
        if (!$user) {
            return response('Not logged in!', 401);
        }

        $cart = Cart::where('user_id', (string)$user->_id)->where('status', 'active')->first();
        if (!$cart) {
            $cart = Cart::create([
                'user_id' => (string)$user->_id,
                'status' => 'active',
            ]);
        }

        $quantity = (int)request('quantity', 1);
        $cartItem = CartItem::where('cart_id', $cart->id)->where('product_id', (string)$productId)->first();
        if ($cartItem) {
            $cartItem->quantity += $quantity;
            $cartItem->save();
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => (string)$productId,
                'quantity' => $quantity,
            ]);
        }

        $product = \App\Models\Products::find($productId);
        $productName = $product ? $product->product_name : 'Product';

        return redirect()->route('cart.index')->with('cart_action', "\"$productName\" Added to Cart.");
    }

    public function update($itemId)
    {
        $item = \App\Models\CartItem::find($itemId);
        if (!$item) {
            return redirect()->route('cart.index');
        }
        $action = request('action');
        if ($action === 'increment') {
            $item->quantity += 1;
            $item->save();
        } elseif ($action === 'decrement' && $item->quantity > 1) {
            $item->quantity -= 1;
            $item->save();
        }
        return redirect()->route('cart.index');
    }

    public function remove($itemId)
    {
        $item = \App\Models\CartItem::find($itemId);
        $productName = $item ? (\App\Models\Products::find($item->product_id)->product_name ?? 'Product') : '';
        if ($item) {
            $item->delete();
        }
        return redirect()->route('cart.index')->with('cart_remove', "\"$productName\" Removed from Cart.");
    }
}

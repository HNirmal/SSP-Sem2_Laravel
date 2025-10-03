<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Products;
use App\Models\Orders;
use App\Models\Order as OrderModel; // Alias for clarity

class OrderController extends Controller
{
    // List orders and summary stats
    public function index()
    {
        $orders = OrderModel::with('user')->orderBy('created_at', 'desc')->paginate(10);
        $totalOrders = OrderModel::count();
        $pendingOrders = OrderModel::where('status', 'pending')->count();
        $deliveredOrders = OrderModel::where('status', 'delivered')->count();
        return view('manage-orders', compact('orders', 'totalOrders', 'pendingOrders', 'deliveredOrders'));
    }

    // Update order status via AJAX
    public function updateStatus(Request $request, $id)
    {
        $order = OrderModel::findOrFail($id); // Use id for SQL
        $order->status = $request->status;
        $order->save();
        return response()->json(['success' => true]);
    }

    // Delete order via AJAX
    public function destroy($id)
    {
        OrderModel::destroy($id); // Use id for SQL
        return response()->json(['success' => true]);
    }

    // Place a new order
    public function place(Request $request)
    {
        $user = Auth::user();
        $cart = Cart::where('user_id', (string)$user->_id)->where('status', 'active')->first();
        if (!$cart) {
            return redirect()->route('cart.index')->with('cart_remove', 'Your Cart is Empty.');
        }

        $items = $cart->items()->get();
        if ($items->count() === 0) {
            return redirect()->route('cart.index')->with('cart_remove', 'Your Cart is Empty.');
        }

        $products = [];
        $total = 0;
        foreach ($items as $item) {
            $product = Products::find($item->product_id);
            if ($product) {
                $products[] = [
                    'product_id' => $item->product_id,
                    'product_name' => $product->product_name,
                    'quantity' => $item->quantity,
                    'price' => $product->price,
                ];
                $total += $product->price * $item->quantity;
            }
        }

        // Generate order_id (simple example, you may want to use a better generator)
        $orderId = 'ORD' . str_pad(Orders::count() + 1, 3, '0', STR_PAD_LEFT);

        Orders::create([
            'order_id' => $orderId,
            'user_id' => (string)$user->_id,
            'user_name' => $user->name,
            'products' => $products,
            'total_price' => $total,
            'status' => 'pending',
            'shipping_info' => [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'country' => $request->country,
                'address' => $request->address,
                'same_billing' => $request->has('same_billing'),
            ],
            'payment_method' => $request->payment_method,
            'notes' => $request->notes,
        ]);

        // Optionally clear the cart
        $cart->items()->delete();
        $cart->delete();

        // Redirect to cart page with success message
        return redirect()->route('cart.index')->with('order_success', 'Order Placed Successfully, Thank you.');
    }
}

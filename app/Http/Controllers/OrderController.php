<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\OrderItem;
use App\Models\Order;

class OrderController extends Controller
{
    public function orderConfirm(Request $request)
    {
        $userId = Auth::id();
        $order = new Order();

        $order->user_id = $userId;

        $order->full_name = $request->full_name;
        $order->phone = $request->phone;
        $order->address = $request->address;
        $order->city = $request->city;
        $order->subtotal = $request->subtotal;
        $order->delivery_charges = $request->delivery_charges;
        $order->total_amount = $request->total_amount;
        $order->save();
        $order->order_number = 'ORD-' . str_pad($order->id, 5, '0', STR_PAD_LEFT);
        $order->save();



        $cartItems = Cart::where('user_id', $userId)->get();

        foreach ($cartItems as $cartItem) {
            $OrderItem = new OrderItem();
            $OrderItem->order_id = $order->id;
            $OrderItem->product_id = $cartItem->product_id;
            $OrderItem->product_name = $cartItem->product->name;
            $OrderItem->formulation = $cartItem->product->formulation;
            $OrderItem->price = $cartItem->product->price;
            $OrderItem->quantity = $cartItem->quantity;
            $OrderItem->subtotal = $cartItem->product->price * $cartItem->quantity;
            $product = $cartItem->product;
            $product->stock -= $cartItem->quantity;
            $product->save();
            $OrderItem->save();


        }

        Cart::where('user_id', $userId)->delete();
        return redirect()->route('buyer.orderSuccess', $order->id);

    }
    public function orderSuccess($orderId)
    {
        $order = Order::with('orderItems.product')->where('id', $orderId)->first();
        foreach ($order->orderItems as $orderItem) {
            $product = $orderItem->product;

            $carts = Cart::where('product_id', $product->id)->get();

            foreach ($carts as $cart) {

                if ($product->stock == 0) {
                    $cart->delete();
                } elseif ($cart->quantity > $product->stock) {
                    $cart->quantity = $product->stock;
                    $cart->save();
                }
            }
        }

        return view('buyer.success-page.success', ['orderNo' => $order->order_number, 'subtotal' => $order->total_amount]);
    }

    public function orderHistory()
    {
        $userId = Auth::id();
        $orders = Order::where('user_id', $userId)
            ->orderBy('status', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(2);

        return view('buyer.myOrders.myOrders', compact('orders'));
    }
}

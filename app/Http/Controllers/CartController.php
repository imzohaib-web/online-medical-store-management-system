<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;


class CartController extends Controller
{
    public function addToCart($productId)
    {
        $userId = Auth::id();
        // dd($userId);

        $cartItem = Cart::where('user_id', $userId)->where('product_id', $productId)->first();
        if ($cartItem) {
            $cartItem->quantity += 1;
            $cartItem->save();
        } else {
            // dd($productId);
            $cartItem = new Cart();
            $cartItem->user_id = $userId;
            $cartItem->product_id = $productId;
            $cartItem->quantity = 1;
            $cartItem->save();
        }

        return back()->with('success', 'Product added to cart!');
    }


    public function showCart()
    {
        $userId = Auth::id();
        $cartDetails = Cart::with('product')->where('user_id', $userId)->get();
        $subtotal = $cartDetails->sum(function ($cd) {
            return $cd->product->price * $cd->quantity;
        });
        // $cartItem = Cart::where('user_id', $userId)->get();
        // foreach ($cartItem as $ci) {
        //     if ($ci->product->stock == 0) {
        //         $ci->delete();
        //         return redirect()->route('cart.showCart');
        //     }
        //     if ($ci->quantity > $ci->product->stock) {
        //         $ci->quantity = $ci->product->stock;
        //         $ci->save();
        //     }
        // }



        return view('buyer.cart.show_cart', ['cartDetails' => $cartDetails, 'subtotal' => $subtotal]);
    }
    public function removeFromCart($productId)
    {

        $userId = Auth::id();
        $cartItem = Cart::where('user_id', $userId)->where('product_id', $productId)->first();
        $cartItem->delete();
        return back();
    }

    public function manageQuantity(Request $request, $productId)
    {

        $userId = Auth::id();
        $cartItem = Cart::where('user_id', $userId)->where('product_id', $productId)->first();
        $prodQuantity = $cartItem->product;
        if ($request->quantity == 'add') {
            if ($cartItem->quantity == $prodQuantity->stock) {
                return redirect()->route('cart.showCart');
            }
            $cartItem->quantity += 1;
        } else {
            $cartItem->quantity -= 1;
            if ($cartItem->quantity == 0) {
                $cartItem->delete();
                return redirect()->route('cart.showCart');

            }
        }

        $cartItem->save();
        return redirect()->route('cart.showCart');
    }
}

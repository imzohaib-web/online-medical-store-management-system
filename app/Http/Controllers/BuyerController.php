<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class BuyerController extends Controller
{
    public function index(Request $request)
    {

        $search = $request->search_name;

        if ($search != "") {
            $products = Product::where('name', 'LIKE', '%' . $search . '%')->orWhere('formulation', 'LIKE', '%' . $search . '%')->get();


            // $products = Product::where('id', $id)->first();
            return view('buyer.dashboard.buyer_dashboard', ['products' => $products]);
        } else {


            $products = Product::get();
            return view('buyer.dashboard.buyer_dashboard', ['products' => $products]);
        }
    }

    
}

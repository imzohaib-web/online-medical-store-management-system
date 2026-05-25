<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search_name;

        if ($search != "") {
            $products = Product::where('name', 'LIKE', '%' . $search . '%')->orWhere('formulation', 'LIKE', '%' . $search . '%')->paginate(8);


            // $products = Product::where('id', $id)->first();
            return view('admin.products.products', ['products' => $products]);
        } else {

            $products = Product::paginate(3);
            return view('admin.products.products', ['products' => $products]);
        }
    }

    public function addProductForm()
    {
        return view('admin.products.add-edit.add_product_form');
    }

    public function addProductDB(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'formulation' => 'required|in:Tablet,Capsule,Syrup,Cream,Injection,Drops',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'expiry' => 'required|date|after:today',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // max 2MB
        ]);

        // dd($request);


        $imageName = time() . "." . $request->image->extension();
        $request->image->move(public_path('medicine/asset'), $imageName);


        $products = new Product();
        $products->name = $request->name;
        $products->formulation = $request->formulation;
        $products->price = $request->price;
        $products->stock = $request->stock;
        $products->expiry = $request->expiry;
        $products->image = $imageName;
        $products->save();

        return redirect()->route('admin.products')->with('success', 'product added successfully');

    }

    public function editProduct($id)
    {
        $products = Product::where('id', $id)->first();
        return view('admin.products.add-edit.edit_product_form', ['product' => $products]);
    }

    public function updateProduct(Request $request, $id)
    {
        // Validate inputs
        $request->validate([
            'name' => 'required|string|max:255',
            'formulation' => 'required|in:Tablet,Capsule,Syrup,Cream,Injection,Drops',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'expiry' => 'required|date|after:today',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        // Find product
        $products = Product::where('id', $id)->first();

        // Check if image uploaded
        if ($request->hasFile('image')) {

            // Delete old image if exists
            $oldImagePath = public_path('medicine/asset/' . $products->image);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }

            // Save new image
            $imageName = time() . "." . $request->image->extension();
            $request->image->move(public_path('medicine/asset'), $imageName);
            $products->image = $imageName;
        }

        // Update basic fields
        $products->name = $request->name;
        $products->formulation = $request->formulation;
        $products->price = $request->price;
        $products->stock = $request->stock;
        $products->expiry = $request->expiry;

        // Save update
        $products->save();

        return redirect()->route('admin.products')->with('success', 'Product updated successfully');
    }


    public function deleteProduct($id)
    {
        $products = Product::where('id', $id)->first();
        $products->delete();
        return redirect()->route('admin.products')->with('success', 'product deleted successfully');
    }
}

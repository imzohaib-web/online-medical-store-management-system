<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        $revenue = Order::where('status', 'confirmed')
            ->sum('total_amount');
        $totalProducts = Product::count();
        $pendingOrder = Order::where('status', 'pending')
            ->count();
        $lowStock = Product::where('stock', '<', 25)
            ->count();



        return view('admin.dashboard.admin_dashboard', [
            'revenue' => $revenue,
            'totalProducts' => $totalProducts,
            'pendingOrder' => $pendingOrder,
            'lowStock' => $lowStock
        ]);
    }

    public function allOrder()
    {
        $orderDetails = Order::orderBy('status')
            ->orderBy('created_at', 'desc')
            ->paginate(4);
        return view('admin.orders.allOrders', ['orderDetails' => $orderDetails]);
    }

    public function orderPlace($id)
    {
        $orderDetails = Order::where('id', $id)->first();
        $orderDetails->status = 'confirmed';
        $orderDetails->save();
        return redirect()->route('admin.allOrder')->with('success', 'Order placed successfully');
    }

    public function showUser(Request $request)
    {
        $search = $request->search_name;

        if ($search != "") {
            $users = User::where('name', 'LIKE', '%' . $search . '%')->where('role', 'buyer')->paginate(3);


            // $products = Product::where('id', $id)->first();
            return view('admin.users.showUser', ['users' => $users]);
        } else {

            $users = User::where('role', 'buyer')->paginate(3);
            return view('admin.users.showUser', ['users' => $users]);
        }
    }




    public function deleteUser($id)
    {
        $user = User::where('id', $id)->first();
        $user->delete();
        return redirect()->route('admin.showUser')->with('success', 'User deleted successfully');
    }

    // Profile Management
    public function editProfile()
    {
        return view('admin.profile.profile');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:8|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Current password does not match']);
            }
            $user->password = $request->new_password;
        }

        $user->save();

        return back()->with('success', 'Profile updated successfully');
    }
}

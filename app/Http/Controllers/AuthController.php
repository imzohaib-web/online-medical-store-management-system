<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Mail\WelcomeEmail;
use Illuminate\Http\Request;
use Symfony\Component\CssSelector\Node\FunctionNode;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function registerationForm()
    {

        return view('authentication.buyer_auth.register');
    }
    public function loginForm()
    {

        return view('authentication.buyer_auth.login');
    }

    public function registerUser(Request $request)
    {


        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = $request->password;
        $user->save();

        Mail::to($user->email)->send(new WelcomeEmail($user));

        return redirect()->route('buyer.loginForm')->with('success', 'user registered successfully');
    }

    public function loginAuth(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if ($user->role === 'admin') {
                // Seller goes to the Admin Dashboard
                return redirect()->route('admin.dashboard');
            }

            // Buyer goes to the Storefront
            return redirect()->route('buyer.dashboard');
        } else {
            return back()->withErrors([
                'login_error' => 'Invalid email or password!',
            ])->withInput();
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('buyer.loginForm');
    }



}

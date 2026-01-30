<?php

namespace App\Http\Controllers;

use App\Models\Register;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function cart()
    {
        return view('cart');
    }

    public function register(Request $request)
    {
    // dd($request->all());   // <--- DEBUG HERE


        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:registers,email',
            'phonenum' => 'required|min:10|max:15',
            'gender' => 'required',
            'password' => 'required|min:6',
            'confirmPassword' => 'required|same:password'
        ]);

        Register::create([
            'name' => $request->name,
            'email' => $request->email,
            'phonenum' => $request->phonenum,
            'gender' => $request->gender,
            'password' => bcrypt($request->password),
        ]);

        return back()->with('success', 'Registration successful!');
    }

     public function loginform(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        //  Corrected: use 'email' column
        $user = Register::where('email', $request->email)->first();

        // Corrected: Hash::check() not Hash::emailcheck()
        if ($user && Hash::check($request->password, $user->password)) {
            Session::put('loginId', $user->id);
            return redirect()->route('cartview');
        //  return back()->with('success', 'Invalid email or password.');

        }
        return back()->with('error', 'Invalid email or password.');
    }

    
}

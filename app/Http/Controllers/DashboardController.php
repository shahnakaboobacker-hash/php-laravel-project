<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;


class DashboardController extends Controller
{

    public function login()
    {
        return view('dashlogin');
    }

    public function submitform(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        //  Corrected: use 'email' column
        $user = User::where('email', $request->email)->first();

        // Corrected: Hash::check() not Hash::emailcheck()
        if ($user && Hash::check($request->password, $user->password)) {
            Session::put('loginId', $user->id);
            return redirect()->route('dashboard');
        }

        return back()->with('error', 'Invalid email or password.');
    }

    // Dashboard page
    public function dashboard()
    {
        $user = null;
        if (Session::has('loginId')) {
            $user = User::find(Session::get('loginId'));
        }

        return view('dashboard', compact('user'));
    }
}

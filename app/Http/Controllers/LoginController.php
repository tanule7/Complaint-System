<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    //@desc Login user
    //@rute GET /login
    public function login(): View
    {
        return view('auth.login');
    }



    //@desc Authenticate user
    //@rute POST /login
    public function authenticate(Request $request): RedirectResponse
    {

        //pravimo request za inpute i smestamo u prom
        $credentials = $request->validate([
            'email' => 'string|email|required',
            'password' => 'string|required',
        ]);

        if (Auth::attempt($credentials)) {

            // time se postavlja sesija 
            // da obezbedimo da nemogc napad sesije
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {

                return redirect()->route('admin.dashboard')->with('success', 'You are now logged in as Admin');
            } elseif (Auth::user()->role === 'sub-admin') {

                return redirect()->route('admin.dashboard')->with('success', 'You are now logged in as Sub-Admin');
            }

            return redirect()->route('user.dashboard')->with('success', 'You are now logged in as User');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records'
        ])->onlyInput('email');
    }


    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}

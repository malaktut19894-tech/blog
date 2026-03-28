<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(){
        return view('Front.pages.login');
    }
    public function dologin(Request $request)
    {
        if (Auth::attempt([
            'email' => $request->email,
            'password' => $request->password,
        ])) {
            $user=Auth::User();
            if ($user->type === 'admin') {
                return redirect()->route('dashboard');
            }
            return redirect()->route('home');
        }
        return back()->with('error','invalid email or password');
    }
    public function logout(){
        Auth::logout();
        return redirect()->route('home');
    }
    public function register(){
        return view('Front.pages.register');
    }

}

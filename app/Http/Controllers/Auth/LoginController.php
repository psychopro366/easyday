<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index(): View {
        return view('auth.login');
    }


    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        if(Auth::attempt($credentials,$request->remember)){
            $user = Auth::user();

            if (!$user->hasVerifiedEmail()) {
                Auth::logout();

                return back()->withErrors([
                    'error' => 'Please verify your email before logging in.'
                ]);
            }


            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email'=>'Invalid credentials'
        ]);
    }
}

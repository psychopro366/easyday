<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;


class DashboardController extends Controller
{
    public function dashboard(): View {

        // Better option (recommended)
        $user = auth()->user()->only(['id', 'name', 'email', 'gender', 'hobbies','profile', 'created_at']);

        /*
        
        If you really want to query the database

        $user = User::select('name', 'email', 'gender', 'hobbies', 'created_at')
        ->find(auth()->id());

        $user = User::select('name', 'email', 'gender', 'hobbies', 'created_at')
        ->where('id', auth()->id())
        ->first();

        */
       
        return view('user.dashboard', compact('user'));
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}

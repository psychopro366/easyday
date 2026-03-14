<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class HomeController extends Controller
{
    public function index() {

        $users = User::query()->select(['name', 'email', 'gender', 'hobbies', 'created_at'])->paginate(10);
       //dd($users['hobbies']);
        return view('home', compact('users'));
    }
}

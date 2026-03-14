<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\RegisterRequest;
use Illuminate\Contracts\View\View;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    public function index(): View {
        return view('auth.register ');
    }

    public function register(RegisterRequest $request) {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            
            // Checks if file exists
            if (!$request->file('profile') || !$request->file('profile')->isValid()) {
                DB::rollBack();
                return redirect()
                ->back()
                ->with('error', 'Invalid File. Please choose a valid file.');
            }

            // Get file from request
            $tmp = $request->file('profile');
            $filename = uniqid().'_'.$tmp->getClientOriginalName();

            // Move file on the server
            $path = $tmp->storeAs('uploads', $filename, 'public');

            $data['profile'] = $path;
            $data['password'] = Hash::make($data['password']);

            $user = User::create($data);
            $user->sendEmailVerificationNotification();
            DB::commit();

            session()->flash('success', 'Registered Successfully.');
            return redirect()->route('login');

        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', '$e->getMessage()');
        }
    }
}

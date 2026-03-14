<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\URL;
use App\Http\Requests\UpdateRequest;
use Illuminate\Support\Facades\Storage;
class UserController extends Controller
{
    public function delete(User $user) {
      //$user->delete();
      return redirect()->back()->with('success', 'User deleted successfully');
  }

  public function edit(User $user)
  {
    return view('user.edit-user', ['user' => $user]);
}

public function update(UpdateRequest $request, User $user) {
    $data = $request->validated();

    if ($request->hasFile('profile')) {

        // delete old image
        if ($user->profile && Storage::disk('public')->exists($user->profile)) {
            Storage::disk('public')->delete($user->profile);
        }

        $filename = uniqid().'_'.$request->file('profile')->getClientOriginalName();

            // Move file on the server
        $path = $request->file('profile')->storeAs('uploads', $filename, 'public');

        $data['profile'] = $path;

    }

    $user->update($data);
    return redirect('/dashboard')
    ->with('success', 'Profile updated successfully');
}


public function verifyEmail(Request $request, $id, $hash) {
    if (!URL::hasValidSignature($request)) {
        dd('hii');
        session()->flash('error', 'Invalid Email Verification Link');
        return redirect()->route('login');
    }

   $user = User::findOrFail($id);
   if (!$user) { 
    session()->flash('error', 'User not found');
    return redirect()->route('login');
}

    if (!hash_equals($hash, sha1($user->getEmailForVerification()))) {
         session()->flash('error', 'Invalid verification hash');
       return redirect()->route('login');
    }

    if (!$user->hasVerifiedEmail()) {
        $user->markEmailAsVerified();
         session()->flash('success', 'Email Verification Successful.');
        return redirect()->route('login');
    }
      //Auth::login($user); // ensure user stays logged in
    session()->flash('success', 'Your email is already verified.');
    return redirect()->route('login');
}

}
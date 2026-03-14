<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\ResetPasswordRequest;
use Illuminate\Support\Facades\Password;
use App\Models\user;
use Hash;
use Illuminate\Support\Str;
class PasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('user.forgot-password');
    }


    public function sendResetLink(ForgotPasswordRequest $request) {
        try {
            $status = Password::sendResetLink(
                $request->only('email')
            );

            if ($status === Password::RESET_LINK_SENT) {
                return redirect()->back()->with('success', 'Reset Link send successfully.');
            }

            return redirect()->back()->with('error', 'Unable to send rest link.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function showResetForm($token)
    {
        return view('user.reset-password', ['token' => $token]);
    }

    public function reset(ResetPasswordRequest $request)
    {

        $status = Password::reset(
            $request->only('email','password','password_confirmation','token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));

                $user->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
                return redirect('login')->with('success', 'Password Reset successfully. Now you can login');
            }
        return redirect()->back()->with('error', 'Unable to reset password. Please try again.');
            
    }
}

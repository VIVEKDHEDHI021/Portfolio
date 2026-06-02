<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Http\Request;

class forgotpasswordController extends Controller
{
    public function showForgotPasswordForm(){
        return view('forgot-password');
    }
    public function VerifyEmail(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'Email not found');
        } else {
            return view('resetpassword', ['email' => $request->email]);
        }
    }
    public function updatePassword(Request $request)
    {
      

        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();
        return redirect('/login')->with('success', 'Password updated successfully');
       
    }
}


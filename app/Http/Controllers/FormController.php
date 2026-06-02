<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class FormController extends Controller
{
    public function getdata(request $request){
         $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6'
    ]);

       User::create([
          'name' => $request->name,
          'email' => $request->email,
          'password' => Hash::make($request->password),
      ]);
      return back()->with('success', 'Data inserted successfully!');
    }

   public function login(Request $request)
{
   $request->validate([
    'email' => 'required|email',
    'password' => 'required',
   ]);

   if(Auth::attempt([
    'email' => $request->email,
    'password' => $request->password,
   ]))
   {
    return redirect()->intended('dashboard');
   } 
    else
    {
     return back()->withErrors([
          'email' => 'Invalid credentials.',
     ]);
   }
   }
}

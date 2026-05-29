<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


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

    public function login(request $request){
        $user= user::where("email",$request->email)->first();

        if($user || !Hash::check($request->password,$user->password)){
            return redirect('/dashboard');
        }
        else{
            return back()->with('error', 'Invalid email or password!');
        }
    }
}

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormController;
use App\Http\Controllers\skillController;
use App\Http\Controllers\forgotpasswordController;

Route::get('/', function () {
    return view('register');
});
Route::get('/login', function () {
    return view('login');
});
Route::get('/home', function () {
    return view('home');
});
Route::get('/nav', function () {
    return view('layouts.nav');
});
Route::get('/dashboard', function () {
    return view('dashboard');
});
// Route::get('/skill', function () {
//     return view('skill');
// });
Route::get('/project', function () {
    return view('project');
});
Route::get('/profile', function () {
    return view('profile');
});
Route::get('/reset-password', function () {
    return view('resetpassword');
});

Route::get('/forgot-password',[forgotpasswordController::class,'showForgotPasswordForm']);
Route::post('/forgot-password',[forgotpasswordController::class,'VerifyEmail']);
Route::post('/reset-password',[forgotpasswordController::class,'updatePassword']);
Route::get('/skill',[skillController::class,'index']);
Route::post('/getdata',[FormController::class,'getdata']);
Route::post('/login',[FormController::class,'login']);

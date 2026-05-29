<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormController;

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
Route::get('/skills', function () {
    return view('skills');
});
Route::get('/project', function () {
    return view('project');
});
Route::get('/profile', function () {
    return view('profile');
});

Route::post('/getdata',[FormController::class,'getdata']);
Route::post('/login',[FormController::class,'login']);

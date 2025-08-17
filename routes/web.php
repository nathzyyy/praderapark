<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;



Route::get('/', function () {
    return view('welcome');
})->name('welcome');


Route::get('/userlogin', function ($id) {
    
});

Route::get('/register',[UserController::class,'register'])->name('register');

Route::get('/login',[UserController::class,'login'])->name('login');

Route::post('/store', [UserController::class, 'store'])->name('users.store');

Route::post('/loginPost',[UserController::class,'loginPost'])->name('login.Post');

Route::get('/logout',[UserController::class,'logout'])->name('logout');
<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::group(['prefix' => 'auth'], function(){
    Route::get('login', [AuthController::class, 'index'])->name('login');
    Route::get('register', [AuthController::class, 'index'])->name('register');
    Route::post('post-login', [AuthController::class, 'postLogin'])->name('login.post'); 
    Route::get('logout', [AuthController::class, 'logout'])->name('logout');
});
Route::get('dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

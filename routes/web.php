<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;

Route::get('/', function () {
    return view('login');
});

Route::get('user-dashboard',[AdminController::class,'user_dashboard'])->name('user.dashboard');

Route::get('login',[LoginController::class,'login_page'])->name('login');
Route::post('login',[LoginController::class,'login'])->name('login');
Route::get('logout',[LoginController::class,'logout'])->name('logout');


Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('admin-dashboard',[AdminController::class,'dashboard'])->name('admin.dashboard');
    Route::get('create-user',[AdminController::class,'create_user'])->name('user.create');
    Route::post('store-user',[AdminController::class,'store_user'])->name('user.store');
});
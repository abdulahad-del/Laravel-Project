<?php

use App\Http\Controllers\AuthManager;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/login', [AuthManager::class , 'login'])->name('login');
Route::get('/registration', [AuthManager::class , 'registration'])->name('registration');

Route::post('/registration',[AuthManager::class , 'registrationPost'])->name('registration.post');
Route::post('/login',[AuthManager::class , 'loginPost'])->name('login.post');

Route::get('/logout', [AuthManager::class , 'logout'])->name('logout');

Route::get('/admin/home',[AuthManager::class,'adminView'])->name('admin.home');

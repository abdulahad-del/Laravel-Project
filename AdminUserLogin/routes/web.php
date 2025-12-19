<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AuthManager;
use App\Http\Controllers\ProfileController;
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


Route::get('/auth/google/redirect', [AuthManager::class, 'redirectToGoogle'])->name('auth.google.redirect');

Route::get('/auth/google/callback', [AuthManager::class, 'handleGoogleCallback'])->name('auth.google.callback');


Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
});




Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');

Route::delete('/admin/users/{id}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');


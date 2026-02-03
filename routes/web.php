<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', function () { 
    return view('auth.login'); 
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('admin')->middleware(['auth', 'role:pengelola'])->group(function () {
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('admin.dashboard'); 
Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
Route::get('/tambah-produk', [ProductController::class, 'create'])->name('products.create');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
Route::get('/profile', [ProfileController::class, 'profile'])->name('admin.profile');
Route::put('/profile/update', [ProfileController::class, 'updateProfile'])->name('admin.profile.update');
});


Route::prefix('admin')->middleware(['auth', 'role:superadmin'])->group(function () {
Route::get('/list-admin', [AuthController::class, 'listAdmin'])->name('admin.list');
Route::get('/admin/list-user', [AuthController::class, 'listUser'])->name('admin.user.list');
Route::delete('/list-admin/{id}', [AuthController::class, 'destroyAdmin'])->name('admin.destroy');
});


Route::prefix('user')->middleware(['auth', 'role:pelanggan'])->group(function () {
Route::get('/dashboard', [ProductController::class, 'userIndex'])->name('user.dashboard');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('user.product.show');
Route::get('/rating', [ProductController::class, 'ratingPage'])->name('user.product.rating');
Route::post('/rating/store', [ProductController::class, 'storeRating'])->name('user.rating.store');
Route::get('/profile', [ProfileController::class, 'profile'])->name('user.profile');
Route::put('/profile/update', [ProfileController::class, 'updateProfile'])->name('user.profile.update');


Route::get('/tentang-umkm', function () {
        return view('tentang.umkm'); 
    })->name('tentang.umkm');
});


<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function(){
    return view('welcome');
});

// Route::get('/admin/product', [ProductController::class, 'index']) ->name('product.index');
// Route::get('/admin/product/create', [ProductController::class, 'create']) ->name('product.create');
// Route::post('/admin/product/create', [ProductController::class, 'store']) ->name('product.store');
// Route::get('/admin/product/{product}/edit', [ProductController::class, 'edit']) ->name('product.edit');
// Route::put('/admin/product/{product}/update', [ProductController::class, 'update']) ->name('product.update');
// Route::delete('/admin/product/{product}/delete', [ProductController::class, 'delete']) ->name('product.delete');




// Login page
Route::get('/login', [LoginController::class, 'index'])
    ->name('login');

// Login form
Route::post('/login', [LoginController::class, 'store'])
    ->name('login.store');
Route::post ('logout', function(){
    Auth::guard('web')->logout();
 
    Session::invalidate();
 
    Session::regenerateToken();
 
    return redirect('/login');
})->name('logout');


// Register page
Route::get('/register', [RegisterController::class, 'index'])
    ->name('register');

// Register form
Route::post('/register', [RegisterController::class, 'store'])
    ->name('register.store');

// For Admin Panel
Route::get('/admin', [AdminController::class,'index'])->name('layouts.admin');


Route::middleware('auth')->group(function () {

    Route::get('/admin', [AdminController::class, 'index'])
        ->name('layouts.admin');

    Route::get('/admin/product', [ProductController::class, 'index'])
        ->name('product.index');

    Route::get('/admin/product/create', [ProductController::class, 'create'])
        ->name('product.create');

    Route::post('/admin/product/create', [ProductController::class, 'store'])
        ->name('product.store');

    Route::get('/admin/product/{product}/edit', [ProductController::class, 'edit'])
        ->name('product.edit');

    Route::put('/admin/product/{product}/update', [ProductController::class, 'update'])
        ->name('product.update');

    Route::delete('/admin/product/{product}/delete', [ProductController::class, 'delete'])
        ->name('product.delete');
});

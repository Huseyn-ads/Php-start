<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\NewsAdminController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;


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


//Protected Routes 
Route::middleware('auth')->group(function () {

    Route::get('/admin', [AdminController::class, 'index'])
        ->name('layouts.admin');

    Route::get('/admin/news', [NewsAdminController::class, 'index'])
        ->name('news.index');

    Route::get('/admin/news/create', [NewsAdminController::class, 'create'])
        ->name('news.create');

    Route::post('/admin/news/create', [NewsAdminController::class, 'store'])
        ->name('news.store');

    Route::get('/admin/news/{news}/edit', [NewsAdminController::class, 'edit'])
        ->name('news.edit');

    Route::put('/admin/news/{news}/update', [NewsAdminController::class, 'update'])
        ->name('news.update');

    Route::delete('/admin/news/{news}/delete', [NewsAdminController::class, 'delete'])
        ->name('news.delete');
});




//For News Section Routes

Route::get('/', [NewsController::class, 'index'])->name('home');

Route::get('/about', [AboutController::class,'about'])->name('about');
Route::get('/contact', [ContactController::class,'contact'])->name('contact');


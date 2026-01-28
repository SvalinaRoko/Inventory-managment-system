<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\SuppliersController;
use App\Http\Middleware\RoleMiddleware;

Route::middleware(['is.authenticated'])->group(function(){
    Route::middleware(['check.role'])->group(function(){
        Route::get('/user/suppliers', [SuppliersController::class, 'index'])->name('suppliers');
    });
    Route::get('/user/products', [ProductsController::class, 'index'])->name('products');
    Route::delete('/products/{id}', [ProductsController::class, 'destroy'])->name('products.destroy'); 
    Route::get('/products/create', [ProductsController::class, 'create'])->name('product.create'); 
    Route::post('/products', [ProductsController::class, 'store'])->name('products.store');
    Route::get('/user/products/{id}/edit', [ProductsController::class, 'edit'])->name('products.edit');
    Route::put('product/{id}', [ProductsController::class, 'update'])->name('products.update');


    Route::get('/welcome/user',[AuthController::class, 'loggedIn'])->name('auth');
    Route::post('/process', [AuthController::class, 'process'])->name('process');
    Route::post('/create', [AuthController::class, 'create'])->name('create');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/',[WelcomeController::class, 'welcome'])->name('welcome');
    Route::get('/about',[WelcomeController::class, 'about'])->name('about');
    Route::get('/login',[WelcomeController::class, 'login'])->name('login');
    Route::get('/register',[WelcomeController::class, 'register'])->name('register');

});

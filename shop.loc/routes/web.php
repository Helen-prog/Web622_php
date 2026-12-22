<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::livewire("/", 'home-component')->name('home');
Route::livewire("/category", 'product.category-component')->name('category');
Route::livewire("/product/{slug}", 'product.product-component')->name('product');
Route::livewire("/cart", 'cart.cart')->name('cart');
Route::livewire("/checkout", 'cart.checkout-component')->name('checkout');


Route::middleware('guest')->group(function(){
    Route::livewire('/register', 'user.register-component')->name('register');
    Route::livewire('/login', 'user.login-component')->name('login');
});

Route::middleware('auth')->group(function(){
    Route::get('/logout', function(){

        Auth::logout();
        return redirect()->route('login');
    })->name('logout');
});
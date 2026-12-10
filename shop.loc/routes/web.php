<?php

use Illuminate\Support\Facades\Route;

Route::livewire("/", 'home-component')->name('home');
Route::livewire("/category", 'product.category-component')->name('category');
Route::livewire("/product", 'product.product-component')->name('product');


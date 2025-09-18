<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('Home');
});

Route::get('/about', function () {
    return view('About');
});

Route::get('/categories', function () {
    return view('Categories');
});

Route::get('/orders', function () {
    return view('Orders');
});

Route::get('/products', function () {
    return view('Products');
});
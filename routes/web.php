<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return page('welcome');
});

Route::get('/', function () {
    return page('home');
});

Route::get('/', function () {
    return page('shop');
});

Route::get('/', function () {
    return page('cart');
});

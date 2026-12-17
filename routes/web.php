<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CoffeeShopController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tentang-kami', [CoffeeShopController::class, 'tentangKami']);
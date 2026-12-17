<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CoffeeShopController extends Controller
{
    public function tentangKami()
    {
        return view('tentang_kami');
    }
}
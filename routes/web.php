<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Halaman latihan GitHub Copilot - seluruh skenario berada di branch demo.
Route::prefix('copilot-lab')->name('copilot-lab.')->group(function () {
    Route::get('/', fn () => view('copilot-lab.index'))->name('index');

    Route::get('/error/blade', function () {
        return view('copilot-lab.errors.blade');
    })->name('error.blade');

    Route::get('/error/database', function () {
        // Sengaja menggunakan nama tabel latihan yang tidak tersedia.
        $records = DB::table('copilot_lab_missing_table')->get();

        return view('copilot-lab.errors.database', compact('records'));
    })->name('error.database');

    Route::get('/error/routing', function () {
        return view('copilot-lab.errors.routing');
    })->name('error.routing');
});

<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [\App\Http\Controllers\ContactController::class, 'index']);
Route::post('/', [\App\Http\Controllers\ContactController::class, 'store']);


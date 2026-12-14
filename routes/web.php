<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/regist', function () {
    return view('regist');
});

Route::post('/regist', [RegisterController::class, 'store']);
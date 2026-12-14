<?php

use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/regist', function () {
    return view('regist');
});

Route::post('/regist', [RegisterController::class, 'store']);

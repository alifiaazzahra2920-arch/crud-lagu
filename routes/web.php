<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaguController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('lagu', LaguController::class);
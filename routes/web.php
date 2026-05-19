<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuDigitalController;

Route::resource('buku', BukuDigitalController::class);

Route::get('/', function () {
    return view('welcome');
});

<?php

use App\Http\Controllers\ContentController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('/post', PostController::class);

Route::resource('/content', ContentController::class);

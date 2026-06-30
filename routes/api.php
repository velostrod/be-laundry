<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

route::get('/', function () {
    return response()->json(['message' => 'API HAS RUN!!!']);
});


Route::post('login', [\App\Http\Controllers\AuthController::class, 'login'])->name('login');

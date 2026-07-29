<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Smoke
Route::get('/smoke', function (Request $request) {
    return "smoke";
});

// User TODO:
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

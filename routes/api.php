<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RegisterController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('register',[RegisterController::class,'register']);
Route::get('show',[RegisterController::class,'show']);
Route::put('edit/{id}',[RegisterController::class,'edit']);
Route::patch('edit/{id}',[RegisterController::class,'edit']);
Route::delete('delete/{id}',[RegisterController::class,'destroy']);

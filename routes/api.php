<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Auth;

Route::get('/user', function (Request $request) {
    return response()->json(['user' => $request->user(), 'posts' => auth()->user()->posts]);
})->middleware('auth:sanctum');
Route::post('register', [AuthController::class, 'register']);

Route::group(['middleware' => 'auth:sanctum'], function() {
    Route::resource('/post', PostController::class);
});

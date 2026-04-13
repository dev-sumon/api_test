<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::post('register', [AuthController::class, 'register'])->name('register');
Route::post('login', [AuthController::class, 'login'])->name('login');


// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:api');


Route::middleware('auth:api')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/index', [UserController::class, 'index'])->name('index');
    Route::get('/auth', [UserController::class, 'auth'])->name('auth');
});

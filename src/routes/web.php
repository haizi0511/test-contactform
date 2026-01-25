<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [ContactController::class,'index']);
Route::post('/confirm', [ContactController::class,'confirm']);
Route::post('/thanks', [ContactController::class,'store']);
Route::post('/back', [ContactController::class,'back']);

Route::get('/register', [AuthController::class,'register']);
Route::get('/login', [AuthController::class,'login']);

Route::middleware('auth')->group(function () {
    Route::get('/admin', [AdminController::class, 'admin']);
});

Route::middleware('auth')->group(function () {
    Route::get('/search', [AdminController::class,'search']);
});

Route::middleware('auth')->group(function () {
    Route::get('/export', [AdminController::class,'export']);
});

Route::middleware('auth')->group(function () {
    Route::delete('/delete', [AdminController::class,'destroy']);
});


<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransportationController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Endpoint untuk Get All dengan Pagination
Route::get('transportations', [TransportationController::class, 'index']);

// Endpoint untuk Get Detail berdasarkan ID
Route::get('transportations/{id}', [TransportationController::class, 'show']);


// Endpoint untuk Update berdasarkan ID (menggunakan PUT)
Route::put('transportations/{id}', [TransportationController::class, 'update']);



// Endpoint untuk Create (Membuat Data Baru)
Route::post('transportations', [TransportationController::class, 'store']);

// Endpoint untuk Update berdasarkan ID
Route::patch('transportations/{id}', [TransportationController::class, 'update']);

// Endpoint untuk Delete berdasarkan ID
Route::delete('transportations/{id}', [TransportationController::class, 'destroy']);

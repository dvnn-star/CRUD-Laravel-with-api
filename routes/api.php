<?php

use App\Http\Controllers\ApiBukuController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
// Route::get('buku',[ApiBukuController::class , 'index']);
// Route::get('buku/{id}',[ApiBukuController::class , 'show']);
// Route::post('buku',[ApiBukuController::class , 'store']);
// Route::put('buku/{id}',[ApiBukuController::class , 'update']);
// Route::delete('buku/{id}',[ApiBukuController::class , 'destroy']);

Route::apiResource('buku',ApiBukuController::class);

<?php

use App\Http\Controllers\BukuController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('buku',[BukuController::class , 'index'])->name('buku.index');
Route::post('buku',[BukuController::class,'store']);
Route::get('buku/edit/{id}',[BukuController::class,'edit'])->name('buku.edit');
Route::put('buku/edit/{id}',[BukuController::class, 'update'])->name('buku.update');
Route::delete('buku/delete/{id}',[BukuController::class , 'destroy'])->name('buku.destroy');
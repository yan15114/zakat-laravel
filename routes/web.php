<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MustahikController;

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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function(){ return redirect()->route('mustahik.index'); });
Route::get('/mustahik', [MustahikController::class,'index'])->name('mustahik.index');
Route::get('/mustahik/create', [MustahikController::class,'create'])->name('mustahik.create');
Route::post('/mustahik', [MustahikController::class,'store'])->name('mustahik.store');
Route::get('/mustahik/{id}', [MustahikController::class,'show'])->name('mustahik.show');

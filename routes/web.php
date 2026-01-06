<?php

use App\Http\Controllers\SpinWheelController;
use Illuminate\Support\Facades\Route;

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


Route::get('/', [SpinWheelController::class,'index'])->name('home');
Route::get('/spin',[SpinWheelController::class,'spin'])->name('spin');
Route::get('/team-picker',[SpinWheelController::class,'teamPicker'])->name('team-picker');
Route::get('/yes-no-picker',[SpinWheelController::class,'yesNoPicker'])->name('yes-no-picker');
Route::get('/wheel-number',[SpinWheelController::class,'wheelNumber'])->name('wheel-number');
Route::get('/number-picker',[SpinWheelController::class,'numberPicker'])->name('number-picker');
Route::get('/contact',[SpinWheelController::class,'contact'])->name('contact');

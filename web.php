<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'sahm'])->name('sahm.index');
Route::get('/shahm', [HomeController::class, 'shahm'])->name('shahm.index');

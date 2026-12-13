<?php

use App\Http\Controllers\ServiceOrderController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/sto');
Route::match(['get', 'post'], '/sto', ServiceOrderController::class)->name('sto');
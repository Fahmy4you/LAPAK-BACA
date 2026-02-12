<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::post('/callback', [HomeController::class, 'callback'])->name('callback');
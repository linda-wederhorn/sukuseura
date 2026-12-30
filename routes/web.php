<?php

use App\Http\Controllers\ProbeController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');
Route::get('/probe/{token}', ProbeController::class);

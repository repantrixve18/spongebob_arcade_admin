<?php

use App\Http\Controllers\GameLogController;
use Illuminate\Support\Facades\Route;

Route::get('/admin/dashboard', [GameLogController::class, 'adminDashboard']);
Route::redirect('/admin', '/admin/dashboard');
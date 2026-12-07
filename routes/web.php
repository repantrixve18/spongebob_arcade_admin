<?php

use App\Http\Controllers\GameLogController;
Route::get('/admin/dashboard', [GameLogController::class, 'adminDashboard']);


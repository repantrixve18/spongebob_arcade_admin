
<?php

use App\Http\Controllers\GameLogController;
use Illuminate\Support\Facades\Route;

Route::post('/save-score', [GameLogController::class, 'store']);
Route::get('/leaderboard', [GameLogController::class, 'leaderboard']);
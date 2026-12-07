
<?php

use App\Http\Controllers\GameLogController;
Route::post('/save-score', [GameLogController::class, 'store']);
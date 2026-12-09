
<?php
namespace App\Http\Controllers;

use App\Models\GameLog;
use Illuminate\Http\Request;

class GameLogController extends Controller
{
    // ... method store() dan adminDashboard() yang sudah ada ...

    public function leaderboard(Request $request)
    {
        $query = GameLog::query()
            ->orderByDesc('score')
            ->latest();

        if ($request->filled('game_name')) {
            $query->where('game_name', $request->string('game_name'));
        }

        // Sesuaikan nama kolom select jika di migrasi lu berbeda
        $scores = $query->take(10)->get();

        return response()->json([
            'status' => 'success',
            'data' => $scores,
        ]);
    }
}
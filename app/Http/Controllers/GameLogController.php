<?php

namespace App\Http\Controllers;

use App\Models\GameLog;
use Illuminate\Http\Request;

class GameLogController extends Controller
{
    public function store(Request $request)
    {
        store()
    }

    public function adminDashboard()
    {
        admin_dashboard();
    }

    public function leaderboard(Request $request)
    {
        try {
            $query = GameLog::query();

            if ($request->filled('game_name')) {
                $query->where('game_name', $request->string('game_name'));
            }

            $scores = $query
                ->orderByDesc('score')
                ->orderByDesc('id')
                ->take(10)
                ->get();

            return response()->json([
                'status' => 'success',
                'data' => $scores,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
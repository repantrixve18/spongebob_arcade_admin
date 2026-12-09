<?php

namespace App\Http\Controllers;

use App\Models\GameLog;
use Illuminate\Http\Request;

class GameLogController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'player_name' => 'required|string|max:100',
            'game_name' => 'required|string|max:100',
            'character_used' => 'nullable|string|max:100',
            'score' => 'required|integer|min:0',
        ]);

        $log = GameLog::create($validated);

        return response()->json([
            'status' => 'success',
            'data' => $log,
        ], 201);
    }

    public function adminDashboard()
{
    $logs = GameLog::orderByDesc('score')->orderByDesc('id')->get();
    $totalPlays = $logs->count();

    return view('admin.dashboard', compact('logs', 'totalPlays'));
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
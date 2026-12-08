<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GameLog;

class GameLogController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'player_name' => 'nullable|string|max:50',
            'game_name' => 'required|string|max:50',
            'character_used' => 'nullable|string|max:30',
            'score' => 'required|integer|min:0',
        ]);

        GameLog::create([
            'player_name' => $validated['player_name'] ?: 'Guest Bikini Bottom',
            'game_name' => $validated['game_name'],
            'character_used' => $validated['character_used'] ?: 'SpongeBob',
            'score' => $validated['score'],
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Skor berhasil dicatat!',
        ], 201);
    }

    public function adminDashboard()
    {
        $logs = GameLog::latest()->take(50)->get();
        $totalPlays = GameLog::count();
        $topScores = GameLog::orderBy('score', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('logs', 'totalPlays', 'topScores'));
    }
}
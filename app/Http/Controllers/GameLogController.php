<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GameLog;

class GameLogController extends Controller
{
    // Menerima data skor yang dikirim dari game JavaScript
    public function store(Request $request)
    {
        $validated = $request->validate([
            'player_name' => 'nullable|string|max:50',
            'game_name' => 'required|string',
            'character_used' => 'nullable|string',
            'score' => 'required|integer',
        ]);

        GameLog::create([
            'player_name' => $request->player_name ?? 'Guest Bikini Bottom',
            'game_name' => $request->game_name,
            'character_used' => $request->character_used ?? 'SpongeBob',
            'score' => $request->score,
        ]);

        return response()->json(['status' => 'success', 'message' => 'Skor berhasil dicatat!']);
    }

    // Menampilkan halaman Dashboard Admin
    public function adminDashboard()
    {
        $logs = GameLog::latest()->take(50)->get(); // Mengambil 50 data permainan terakhir
        $totalPlays = GameLog::count(); // Total berapa kali game dimainkan
        $topScores = GameLog::orderBy('score', 'desc')->take(5)->get(); // Leaderboard 5 skor tertinggi

        return view('admin.dashboard', compact('logs', 'totalPlays', 'topScores'));
    }
}
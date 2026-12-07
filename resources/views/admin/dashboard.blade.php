<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Spongebob Arcade</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-sky-400 text-slate-800 min-h-screen p-6">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold mb-6 text-yellow-200 drop-shadow-md">Bikini Bottom Arcade - Admin Dashboard</h1>

        <!-- Statistik Ringkas -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white/90 backdrop-blur p-6 rounded-xl shadow-lg border border-sky-200">
                <h3 class="text-slate-500 text-sm font-semibold">Total Game Dimainkan</h3>
                <p class="text-4xl font-bold text-sky-600 mt-2">{{ $totalPlays }}</p>
            </div>
            <div class="bg-white/90 backdrop-blur p-6 rounded-xl shadow-lg border border-sky-200">
                <h3 class="text-slate-500 text-sm font-semibold">Status Sistem</h3>
                <p class="text-xl font-bold text-emerald-600 mt-2">🟢 Connected & Tracking Active</p>
            </div>
        </div>

        <!-- Tabel Aktivitas Player -->
        <div class="bg-white/90 backdrop-blur rounded-xl shadow-lg overflow-hidden border border-sky-200">
            <div class="p-4 bg-sky-500 text-white font-bold text-lg border-b border-sky-400">
                Log Aktivitas & Skor Pemain Terbaru
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-sky-100 text-sky-900 text-sm">
                            <th class="p-3">Waktu</th>
                            <th class="p-3">Nama Player</th>
                            <th class="p-3">Game</th>
                            <th class="p-3">Karakter</th>
                            <th class="p-3">Skor</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sky-100 text-sm">
                        @forelse($logs as $log)
                        <tr class="hover:bg-sky-50">
                            <td class="p-3 text-slate-600">{{ $log->created_at->format('d M Y, H:i') }}</td>
                            <td class="p-3 font-semibold text-sky-700">{{ $log->player_name }}</td>
                            <td class="p-3">{{ $log->game_name }}</td>
                            <td class="p-3">{{ $log->character_used ?? '-' }}</td>
                            <td class="p-3 font-bold text-emerald-600">{{ $log->score }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-slate-400">Belum ada data game yang masuk, men!</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
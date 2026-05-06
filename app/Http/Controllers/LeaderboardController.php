<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Joki;
use App\Models\Worker;
use App\Models\Game;

class LeaderboardController extends Controller
{
    public function index(Request $request)
    {
        $gameId = $request->get('game_id');
        
        // Top Joki berdasarkan total earning
        $queryJoki = Joki::with('game')->where('is_active', true);
        if ($gameId) {
            $queryJoki->where('game_id', $gameId);
        }
        $topJokis = $queryJoki->orderBy('total_earning', 'desc')
            ->limit(10)
            ->get();
        
        // Top Worker berdasarkan total earning
        $queryWorker = Worker::where('is_active', true);
        if ($gameId) {
            $gameName = Game::find($gameId)->name ?? null;
            if ($gameName) {
                $queryWorker->where('game_expertise', $gameName);
            }
        }
        $topWorkers = $queryWorker->orderBy('total_earning', 'desc')
            ->limit(10)
            ->get();
        
        $games = Game::where('is_active', true)->get();
        
        return view('leaderboard.index', compact('topJokis', 'topWorkers', 'games', 'gameId'));
    }
}
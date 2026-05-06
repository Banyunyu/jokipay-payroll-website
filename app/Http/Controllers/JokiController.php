<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Joki;
use App\Models\Game;
use Illuminate\Support\Facades\Hash;

class JokiController extends Controller
{
    public function index()
    {
        $jokis = Joki::with('game')->orderBy('total_earning', 'desc')->get();
        return view('jokis.index', compact('jokis'));
    }
    
    public function create()
    {
        $games = Game::where('is_active', true)->get();
        return view('jokis.create', compact('games'));
    }
    
    public function store(Request $request)
    {
        // Debug: lihat data yang masuk
        // dd($request->all());
        
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:jokis',
            'email' => 'required|email|unique:jokis',
            'password' => 'required|min:6',
            'phone' => 'required',
            'game_id' => 'required',
            'current_rank' => 'required',
            'target_rank' => 'required',
        ]);
        
        $data = $request->all();
        $data['password'] = Hash::make($request->password);
        
        // Hitung target fee (setiap rank Rp 200.000)
        $data['target_fee'] = $this->calculateTargetFee($request->game_id, $request->current_rank, $request->target_rank);
        
        // Set default values
        $data['total_earning'] = 0;
        $data['pending_payout'] = 0;
        $data['is_active'] = true;
        
        Joki::create($data);
        
        return redirect()->route('jokis.index')->with('success', 'Joki berhasil ditambahkan!');
    }
    
    public function show(Joki $joki)
    {
        $averageRating = $joki->reviews()->avg('rating') ?? 0;
        return view('jokis.show', compact('joki', 'averageRating'));
    }
    
    public function edit(Joki $joki)
    {
        $games = Game::where('is_active', true)->get();
        return view('jokis.edit', compact('joki', 'games'));
    }
    
    public function update(Request $request, Joki $joki)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'game_id' => 'required',
            'current_rank' => 'required',
            'target_rank' => 'required',
        ]);
        
        $data = $request->all();
        
        // Hitung ulang target fee
        $data['target_fee'] = $this->calculateTargetFee($request->game_id, $request->current_rank, $request->target_rank);
        
        $joki->update($data);
        
        return redirect()->route('jokis.index')->with('success', 'Joki berhasil diupdate!');
    }
    
    public function destroy(Joki $joki)
    {
        $joki->delete();
        return redirect()->route('jokis.index')->with('success', 'Joki berhasil dihapus!');
    }
    
    private function calculateTargetFee($gameId, $currentRank, $targetRank)
    {
        $rankLists = [
            1 => ['Warrior', 'Elite', 'Master', 'Grandmaster', 'Epic', 'Legend', 'Mythic', 'Mythical Honor', 'Mythical Glory', 'Mythical Immortal'],
            2 => ['Bronze', 'Silver', 'Gold', 'Platinum', 'Diamond', 'Crown', 'Ace', 'Ace Master', 'Ace Dominator', 'Conqueror'],
            3 => ['Bronze', 'Silver', 'Gold', 'Platinum', 'Diamond', 'Heroic', 'Grandmaster']
        ];
        
        $ranks = $rankLists[$gameId] ?? [];
        
        if (empty($ranks)) {
            return 0;
        }
        
        $currentIndex = array_search($currentRank, $ranks);
        $targetIndex = array_search($targetRank, $ranks);
        
        if ($currentIndex !== false && $targetIndex !== false && $targetIndex > $currentIndex) {
            $rankDiff = $targetIndex - $currentIndex;
            return $rankDiff * 200000;
        }
        
        return 0;
    }
}
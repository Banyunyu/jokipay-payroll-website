<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Joki;
use App\Models\Game;
use Illuminate\Support\Facades\Hash;

class JokiSeeder extends Seeder
{
    public function run()
    {
        $ml = Game::where('name', 'Mobile Legends')->first();
        
        Joki::create([
            'name' => 'Joki Putra',
            'username' => 'jokiputra',
            'email' => 'joki1@example.com',
            'password' => Hash::make('password123'),
            'phone' => '081234567890',
            'game_id' => $ml->id,
            'current_rank' => 'Mythic',
            'total_earning' => 3200000,
            'pending_payout' => 500000,
            'is_active' => true
        ]);
    }
}   
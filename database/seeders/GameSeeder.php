<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Game;

class GameSeeder extends Seeder
{
    public function run()
    {
        $games = [
            ['name' => 'Mobile Legends', 'icon' => 'ml.png'],
            ['name' => 'PUBG Mobile', 'icon' => 'pubg.png'],
            ['name' => 'Free Fire', 'icon' => 'ff.png'],
        ];
        
        foreach ($games as $game) {
            Game::create($game);
        }
    }
}
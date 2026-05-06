<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RankPrice;
use App\Models\Game;

class RankPriceSeeder extends Seeder
{
    public function run()
    {
        $ml = Game::where('name', 'Mobile Legends')->first();
        
        $prices = [
            ['from_rank' => 'Epic V', 'to_rank' => 'Legend V', 'price' => 200000],
            ['from_rank' => 'Legend V', 'to_rank' => 'Mythic', 'price' => 400000],
            ['from_rank' => 'Mythic', 'to_rank' => 'Mythical Glory', 'price' => 800000],
        ];
        
        foreach ($prices as $price) {
            RankPrice::create(array_merge($price, ['game_id' => $ml->id]));
        }
    }
}
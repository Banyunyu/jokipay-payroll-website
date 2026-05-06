<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RankPrice extends Model
{
    protected $fillable = ['game_id', 'from_rank', 'to_rank', 'price'];
    
    public function game()
    {
        return $this->belongsTo(Game::class);
    }
    
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
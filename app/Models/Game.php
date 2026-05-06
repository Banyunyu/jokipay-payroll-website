<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = ['name', 'icon', 'is_active'];
    
    public function rankPrices()
    {
        return $this->hasMany(RankPrice::class);
    }
    
    public function jokis()
    {
        return $this->hasMany(Joki::class);
    }
}
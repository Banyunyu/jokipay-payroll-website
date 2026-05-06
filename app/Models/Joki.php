<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Joki extends Model
{
    protected $fillable = [
        'name', 'username', 'email', 'password', 'phone', 
        'game_id', 'current_rank', 'target_rank', 'target_fee',
        'total_earning', 'pending_payout', 'is_active'
    ];
    
    protected $hidden = ['password'];
    
    protected $casts = [
        'target_fee' => 'decimal:2',
        'total_earning' => 'decimal:2',
        'pending_payout' => 'decimal:2',
    ];
    
    public function game()
    {
        return $this->belongsTo(Game::class);
    }
    
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
    
    public function payoutRequests()
    {
        return $this->hasMany(PayoutRequest::class);
    }
    
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
    
    public function getAverageRatingAttribute()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Worker extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'age', 'origin', 'game_expertise',
        'total_orders_completed', 'total_accounts_boosted',
        'total_earning', 'balance', 'bio', 'is_active'
    ];
    
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
    
    public function payoutRequests()
    {
        return $this->hasMany(PayoutRequest::class);
    }
}
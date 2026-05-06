<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
protected $fillable = [
    'order_number', 
    'joki_id', 
    'worker_id', 
    'customer_name',
    'customer_contact', 
    'game_id_customer', 
    'total_price', 
    'joki_commission', 
    'worker_earning', 
    'estimated_days',
    'estimated_completion', 
    'work_status', 
    'status', 
    'note',
];
    
    public function joki()
    {
        return $this->belongsTo(Joki::class);
    }
    
    public function worker()
    {
        return $this->belongsTo(Worker::class);
    }
    
    public function rankPrice()
    {
        return $this->belongsTo(RankPrice::class);
    }
    
    public function review()
    {
        return $this->hasOne(Review::class);
    }
}
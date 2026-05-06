<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['order_id', 'joki_id', 'rating', 'comment'];
    
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    
    public function joki()
    {
        return $this->belongsTo(Joki::class);
    }
}
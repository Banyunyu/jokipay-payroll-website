<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayoutRequest extends Model
{
    protected $fillable = [
        'worker_id', 'amount', 'worker_balance_before', 
        'worker_balance_after', 'status', 'note', 'approved_at'
    ];
    
    public function worker()
    {
        return $this->belongsTo(Worker::class);
    }
}
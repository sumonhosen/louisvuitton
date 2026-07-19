<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recharge extends Model
{
    use HasFactory;
    protected $table = 'recharges';

    protected $fillable = [
        'amount',
        'type',
        'user_id',
        'status',
        'remark'
    ];
    
    public function member()
    {
        return $this->belongsTo(User::class, 'user_id','id');
    }
    
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Withdraw extends Model
{
    use HasFactory;

    protected $table = 'withdraws';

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
    public function account()
    {
        return $this->belongsTo(BindAccount::class, 'user_id','user_id');
    }
}

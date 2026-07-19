<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BindAccount extends Model
{
    use HasFactory;

    protected $table = 'bind_accounts';

    protected $fillable = [
        'mobileAccName',
        'mobileAccNumber',
        'accHolderName',
        'accNumber',
        'bankName',
        'branceName',
        'routingNumber',
        'type',
        'walletType',
        'user_id',
        'status'
    ];
    
    public function member()
    {
        return $this->belongsTo(User::class, 'user_id','id');
    }
}


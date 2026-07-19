<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderComission extends Model
{
    use HasFactory;
    protected $table = 'order_comissions';

    protected $fillable = [
                    'memberId',
                    'orderType',
                    'productValue', 
                    'comissonBdt',
                    'comissionParsent',
                    'status'
                    ];
}

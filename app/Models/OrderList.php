<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderList extends Model
{
    use HasFactory;

    protected $table = 'order_lists';

    protected $fillable = [
            'type',
            'order_id',
            'user_id',
            'product_id',
            'category',
            'name',
            'price',
            'departure',
            'arrival',
            'comission',
            'giftType',
            'status',
            'is_short',
            'is_trail'
        ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id','id');
    }
        
    public function member()
    {
        return $this->belongsTo(User::class, 'user_id','id');
    }
}

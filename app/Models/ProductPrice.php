<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductPrice extends Model
{
    use HasFactory;
    protected $table = 'product_prices';
    protected $fillable = ['product_id','price','member_id'];
    
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id','id');
    }
        
    public function member()
    {
        return $this->belongsTo(User::class, 'member_id','id');
    }
}

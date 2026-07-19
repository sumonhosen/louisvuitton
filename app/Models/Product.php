<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $table = 'products';
    protected $fillable = ['product_id','category,name','departure','arrival','noPerson','price','comission','image','status','description'];
    
    public function productPrice()
    {
        return $this->hasOne(TempOrder::class, 'product_id', 'id')
                    ->select('id', 'giftType');
    }

}

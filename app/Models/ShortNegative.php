<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShortNegative extends Model
{
    use HasFactory;
    protected $table = 'short_negatives';

    protected $fillable = [
        'memberId',
        'giftType',
        'orderId',
        'orderAmountRange',
        'noOfTargetOrder',
        'negativeBonusBalance',
        'orderOfAmount'];

        public function product()
        {
            return $this->belongsTo(Product::class, 'orderId','id');
        }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserGiftBonus extends Model
{
    use HasFactory;

    protected $table = 'user_gift_bonus';
    protected $fillable = ['user_id', 'product_id', 'bonus_amount'];

}

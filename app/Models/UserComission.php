<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserComission extends Model
{
    use HasFactory;
    protected $table = 'user_comissions';
    protected $fillable = ['user_id', 'comission'];
}

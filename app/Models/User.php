<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const CREDIT_SCORE_MIN = 80;

    public const CREDIT_SCORE_MAX = 100;

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            if (in_array($user->isRole, ['admin', 'superadmin'], true)) {
                return;
            }
            $v = $user->creditScore;
            if ($v !== null && $v !== '' && (int) $v > 0) {
                return;
            }
            $user->creditScore = random_int(self::CREDIT_SCORE_MIN, self::CREDIT_SCORE_MAX);
        });
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    
    protected $table = 'users';
    protected $fillable = [
        'uaccid',
        'mobileCode',
        'mobileNumber',
        'name',
        'email',
        'phone',
        'password',
        'withdrawPassword',
        'invitationCode',
        'referBy',
        'creditScore',
        'memberLevel',
        'isSingular',
        'transactionPassword',
        'rawPassword',
        'isRole',
        'isWithdraw',
        'parentId',
        'noOfOrder',
        'balance',
        'trailBalance',
        'is_trail',
        'pendingBalance',
        'negativeBonusBalance',
        'comission',
        'commission_reset_at',
        'is_bonus',
        'bonusBalance',
        'bonusOrderNo',
        'rechargeScreenshort',
        'memberNote',
        'reputationPoint',
        'status',
        'ip_addr'

    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    

    public function recharges()
    {
        return $this->hasMany(Recharge::class, 'user_id', 'id')->where('status', 1);
    }

    public function withdraws()
    {
        return $this->hasMany(Withdraw::class, 'user_id', 'id')->where('status', 1);
    }

    public function orders()
    {
        return $this->hasMany(OrderList::class, 'user_id', 'id')->where('status', 1);
    }

    // Accessors
    public function getTotalRechargeAttribute()
    {
        return $this->recharges->sum('amount');
    }

    public function getTotalWithdrawAttribute()
    {
        return $this->withdraws->sum('amount');
    }

    public function getTotalOrderAttribute()
    {
        return $this->orders->count();
    }
}

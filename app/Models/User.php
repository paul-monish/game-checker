<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'stripe_customer_id',
        'address',
        'bio'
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
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function userActiveSubscription()
    {
        return $this->hasOne(SubscriptionModel::class);
    }


    public function user()
    {
        return $this->belongsTo(SubscriptionModel::class, 'user_id', 'id');
    }

    public function getMatchUser_One(){
        return $this->belongsTo(MatchRoomModel::class , 'user_one' , 'id');
    }

    public function getMatchUser_Two(){
        return $this->belongsTo(MatchRoomModel::class , 'user_two' , 'id');
    }

    public function getMatchWinner_User(){
        return $this->belongsTo(MatchRoomModel::class , 'winner_id' , 'id');
    }
}

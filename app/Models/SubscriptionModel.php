<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionModel extends Model
{
    protected $table = 'subscriptions';
    use HasFactory;
    protected $fillable = [
        'status',
    ];

    public function user()  {
        return $this->hasOne(User::class , 'id' , 'user_id');
    }
}

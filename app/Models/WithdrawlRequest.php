<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WithdrawlRequest extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id', 'paypal_email', 'amount', 'status'
    ];

    // Relation to User model
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

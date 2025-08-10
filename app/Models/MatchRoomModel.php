<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MatchRoomModel extends Model
{
    use HasFactory;
    protected $table = 'match_rooms';
    
    public function getMatchUserOne(){
        return $this->belongsTo(User::class, 'user_one');
    }
    
    public function getMatchUserTwo(){
        return $this->belongsTo(User::class, 'user_two');
    }
 
    
    
    public function getMatchUser_One(){
        return $this->hasOne(User::class , 'id' , 'user_one');
    }

    public function getMatchUser_Two(){
        return $this->hasOne(User::class , 'id' , 'user_two');
    }

    public function getMatchWinner_User(){
        return $this->hasOne(User::class , 'id' , 'winner_id');
    }

}

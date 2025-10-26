<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class FollowingModel extends Model
{
    protected $table = 'followings'; // your table name
    protected $fillable = ['user_id', 'following_id'];

    // User who is following someone
    public function follower()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // User who is being followed
    public function following()
    {
        return $this->belongsTo(User::class, 'following_id');
    }
}


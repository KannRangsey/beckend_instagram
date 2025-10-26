<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class FollowerModel extends Model
{
    protected $table = 'followers';

    // No auto-incrementing primary key
    public $incrementing = false;

    // No timestamps in this pivot-like table
    public $timestamps = false;

    // Tell Eloquent there is no primary key
    protected $primaryKey = null;

    protected $fillable = ['user_id', 'follower_id'];

    /**
     * The user who is being followed.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * The user who follows.
     */
    public function follower()
    {
        return $this->belongsTo(User::class, 'follower_id');
    }
}

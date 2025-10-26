<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'full_name',
        'email',
        'password',
        'phone',
        'profile',
        'bio'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function posts()
    {
        return $this->hasMany(PostsModel::class, 'user_id');
    }

    public function comments()
    {
        return $this->hasMany(CommentModel::class, 'user_id');
    }

    /**
     * Users who follow this user
     */
    public function followers()
    {
        return $this->belongsToMany(
            User::class,
            'followers',
            'user_id',      // the user being followed
            'follower_id'   // the one who follows
        );
    }

    /**
     * Users this user is following
     */
    public function following()
    {
        return $this->belongsToMany(
            User::class,
            'followers',
            'follower_id',  // current user
            'user_id'       // target user
        );
    }

    /**
     * Check if this user is followed by another user
     */
    public function isFollowedBy(User $otherUser): bool
    {
        return $this->followers()->where('follower_id', $otherUser->id)->exists();
    }
}

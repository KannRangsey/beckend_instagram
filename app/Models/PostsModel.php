<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\LikesModel;
use App\Models\CommentModel;
class PostsModel extends Model
{
    protected $table = 'posts';
    protected $primaryKey = 'post_id';
    protected $fillable = ['caption', 'media', 'user_id'];

    // Relationship: Post belongs to User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relationship: Post has many Likes
    public function likes()
    {
        return $this->hasMany(LikesModel::class, 'post_id');
    }
    public function comments()
    {
        return $this->hasMany(CommentModel::class, 'post_id');
    }
}

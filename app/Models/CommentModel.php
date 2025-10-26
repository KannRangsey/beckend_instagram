<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\PostsModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class CommentModel extends Model
{
    //
    use HasFactory;
    protected $table = 'comments';
    protected $primaryKey = 'comment_id';
    protected $fillable = [
        'post_id', 
        'user_id', 
        'text'
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }
    public function post()
    {
        return $this->belongsTo(PostsModel::class,'post_id');
    }
}

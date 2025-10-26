<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PostsModel;
use App\Models\User;
class LikesModel extends Model
{
    //
    protected $table = 'likes';
    protected $primaryKey = 'like_id';
    protected $fillable = ['user_id', 'post_id'];
    
  public function post()
  {
      return $this->belongsTo(PostsModel::class, 'post_id');
  }
  public function user()
  {
      return $this->belongsTo(User::class, 'user_id');
  }
}

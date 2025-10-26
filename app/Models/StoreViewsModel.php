<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\StoreModel;
use App\Models\User;
class StoreViewsModel extends Model
{
    //
    protected $table = 'store_views';
    public $timestamps = false;
    public $fillable = ['user_id', 'store_id'];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function store(){
        return $this->belongsTo(StoreModel::class, 'store_id');
    }
}

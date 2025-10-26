<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
class StoreModel extends Model
{
    //
    protected $table = 'stores';

    public $timestamps = false;
    protected $primaryKey = 'store_id';
    protected $fillable = [
        'user_id',
        'media_url',
        'caption',
        'expires_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

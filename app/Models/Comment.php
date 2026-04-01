<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = ['user_id','post_id','content'];

    public function replies() {
        return $this->hasMany(Reply::class);
    }

    public function likes() {
        return $this->morphMany(Like::class, 'likeable');
    }
}

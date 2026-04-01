<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reply extends Model
{
    protected $fillable = ['user_id','comment_id','content'];

    public function likes() {
        return $this->morphMany(Like::class, 'likeable');
    }
}

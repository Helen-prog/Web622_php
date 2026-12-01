<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public function getPost(){
        return $this->hasOne(Post::class);
    }

    public function posts(){
        return$this->hasMany(Post::class);
    }
}

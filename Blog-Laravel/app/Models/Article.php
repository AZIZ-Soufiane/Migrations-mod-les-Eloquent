<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{

        public function user()
    {
        return $this->belongsTo(User::class);
    }

        public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

     use HasFactory;

    protected $fillable = [
        'user_id', 'title', 'slug', 'excerpt', 'content'
    ];
}

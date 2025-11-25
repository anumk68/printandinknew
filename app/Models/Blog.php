<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $table = "blogs";
    protected $fillable = ['title', 'content', 'tags', 'image', 'slug'];

    protected $casts = [
        'tags' => 'array',
    ];

    public function comment(){
        return $this->hasMany(Comment::class, 'blog_id', 'id');
    }
}

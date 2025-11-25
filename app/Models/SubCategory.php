<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model
{
    protected $table = "sub_categories";
    protected $fillable = ['cat_id', 'sub_cat_slug', 'sub_category'];

    public function category(){
        return $this->belongsTo(Category::class, 'cat_id', 'id');
    }
}

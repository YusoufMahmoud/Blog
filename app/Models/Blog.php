<?php

namespace App\Models;

use App\Models\Comment;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
protected $fillable = ["name","image","category_id","user_id","description"];
public function user()
{
    return $this->belongsTo(User::class);
}
public function category()
{
    return $this->belongsTo(Category::class);
}
public function comments()
{
    return $this->hasMany(Comment::class);
}

}

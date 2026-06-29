<?php

namespace App\Http\Controllers;

use App\Http\Requests\SingleBlogRequest;
use App\Models\Blog;
use App\Models\Comment;
use Illuminate\Http\Request;

class SingleBlog extends Controller
{
    public function view($id)
    {
    
        $blog=Blog::find($id);
        return view("theme.single",compact("blog"));
    }
    public function store($id, SingleBlogRequest $request)
    {
$comment=$request->validated();
$comment["blog_id"]=$id;
Comment::create($comment);
return back()->with("comment","comment success");
    }

      
}

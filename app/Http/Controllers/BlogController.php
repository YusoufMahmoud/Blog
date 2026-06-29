<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\BlogRequest;
use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $category=Category::all();
        return view("theme.blogs.create",compact("category"));
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BlogRequest $request)
    {
        if($request->hasFile("image"))
            {
                $data=$request->validated();
                $image=$request->image;
                $imagename=time()."_".$image->getClientOriginalName();
                $image->storeAs("blogs",$imagename,"public");
                $data["category_id"]=$request->category_id;
                $data["image"]=$imagename;
                $data["user_id"]=Auth::user()->id;
                 Blog::create($data);
                 return back()->with("add","add success");
                
            }
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        $category=Category::all();

        return view("theme.blogs.edit",compact("blog","category"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BlogRequest $request, Blog $blog)
    {
       if($blog->user_id==Auth::user()->id)
        {
             if($request->hasFile("image"))
            {
                Storage::delete("public/blogs/$blog->image");
                $data=$request->validated();
                $image=$request->image;
                $imagename=time()."_".$image->getClientOriginalName();
                $image->storeAs("blogs",$imagename,"public");
                $data["category_id"]=$blog->category_id;
                $data["image"]=$imagename;
                $blog->update($data);
                return back()->with("edit","edit success");
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {
         if($blog->user_id==Auth::user()->id)
        {
        Storage::delete("public/blogs/$blog->image");
        $blog->comments()->delete();
        $blog->delete();
        return back()->with("delete","delete success");
          }

        //
    }
    public function myBlog()
    {
        $blogs=Blog::where("user_id",Auth::user()->id)->paginate(3);
        return view("theme.blogs.myblog",compact("blogs"));
    }
}


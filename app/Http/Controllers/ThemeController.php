<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\Request;

class ThemeController extends Controller
{
public function index()
{
    $blogs=Blog::paginate(4);
    return view("theme.index",compact("blogs"));

}
public function contact()
{
return view("theme.contact");
}
public function category($id)
{
    $compare=Category::all();
   foreach($compare as $com)
    {
        if($id==$com->id)
            {
                     $blogs=Blog::where("category_id",$id)->paginate(2);
            return view("theme.category",compact("blogs"));
            }
            
            }
                abort(404);    
            //     $blogs=Blog::where("category_id",$id)->paginate(2);
            // return view("theme.category",compact("blogs"));
}
}

<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SingleBlog;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\ThemeController;
use Illuminate\Support\Facades\Route;

// Basics Route Start
Route::controller(ThemeController::class)->name("theme.")->group(function(){
Route::get("/","index")->name("index");
Route::get("/category/{id}","category")->name("category");
Route::get("/contact","contact")->name("contact");
});
//Route Subscribers start
Route::post("/subscriberstore",[SubscriberController::class,"store"])->name("subcriber");
//Route Subscribers End
 

//Route Contact Start
Route::post("/contactstore",[ContactController::class,"store"])->name("contactstore");
//Route Contact End


//Route Resource Blog start

Route::resource("blog",BlogController::class)->middleware("auth");
//Route Resource Blog end



//Route myBlog Start
Route::get('/blog',[BlogController::class,"myblog"])->name("myblog");
//Route myBlog End


//Route SingleBlog Start
Route::get("/singleblog/{id}",[SingleBlog::class,"view"])->name("singleblog");
// Route SingleBlog End
Route::post("/singlestore/{id}",[SingleBlog::class,"store"])->name("single.store");

//Route StoreComment Start

//Route  StoreComment End

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

require __DIR__.'/auth.php';

<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request){
        $categories=Category::get();
        $posts = Post::with('user')->when($request->category_id,function ($q) use ($request){
            $q->where('category_id',$request->category_id);
        })->latest()->get();
        return view('Front.pages.home',['posts'=>$posts,'categories'=>$categories]);
    }
}

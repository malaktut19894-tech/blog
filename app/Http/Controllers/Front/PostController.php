<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
public function view($id){
    $post=Post::with('comments')->findOrFail($id);
    return view('Front.pages.post_view',['post'=>$post]);
}
public function index(Request $request){

        $posts = Post::with(['tags','category'])
            ->when($request->tag_id,function ($q) use ($request){
                $q->whereHas('tags', function($q) use ($request){
                    $q->where('tags.id', $request->tag_id);
                });
            })->get();

    return view('Front.pages.posts',['posts'=>$posts]);
}
}

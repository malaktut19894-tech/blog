<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
   public function index(Request $request){
       $posts=Post::with('category','tags')->get();
       return view('Admin.pages.posts',['posts'=>$posts]);
   }
   public function add(){
       $categories=Category::get();
       $tags=Tag::get();
       return view('Admin.pages.add_post',['categories'=>$categories,'tags'=>$tags]);
   }
   public function store(Request $request){

       if($request->hasFile('image')){
           $ImageName = time(). '.' .$request->image->extension();
           $request->image->move(public_path('uploads'),$ImageName);
       }
       else{
           $ImageName=null;
       }
       $post=Post::create([
           'title'=>$request->title,
           'category_id'=>$request->category_id,
           'content'=>$request->contents,
           'user_id'=>Auth::id(),
           'image'=>$ImageName,
       ]);
       $post->tags()->sync($request->tag_ids ??[]);
       return redirect()->route('posts');
   }
   public function edit($id){
       $categories=Category::get();
       $tags=Tag::get();
       $post=Post::findorfail($id);
       return view('Admin.pages.edit_post',['post'=>$post,'categories'=>$categories,'tags'=>$tags]);
   }
   public function update($id,Request $request){
       $post=Post::findorfail($id);
       if($request->hasFile('image')){
           $ImageName = time(). '.' .$request->image->extension();
           $request->image->move(public_path('uploads'),$ImageName);
       }
       else{
           $ImageName=$post->image;
       }
       $post->update([
           'title'=>$request->title,
           'category_id'=>$request->category_id,
           'content'=>$request->contents,
           'user_id'=>Auth::id(),
           'image'=>$ImageName,
       ]);
       $post->tags()->sync($request->tag_ids ??[]);
       return redirect()->route('posts');
   }
   public function view($id){
       $post=Post::with('comments','category','tags')->find($id);
       return view('Admin.pages.view_post',['post'=>$post]);
   }
   public function delete($id){
       $post=Post::findorfail($id);
       $post->tags()->detach();
       $post->delete();
       return redirect()->route('posts')->with('success','post deleted');
   }


}

<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Like;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
   public function toggle($id){
        $post=Post::findorfail($id);
        $like=Like::Query()->where('user_id',Auth::id())
            ->where('post_id',$id)->first();
        if($like){
            $like->delete();
            return back();
        }
        Like::create([
            'user_id'=>Auth::id(),
            'post_id'=>$post->id,
        ]);
        return back();
   }
}

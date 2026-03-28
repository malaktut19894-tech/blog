<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request){
        Comment::create([
            'user_id'=>Auth::id(),
            'post_id'=>$request->post_id,
            'content'=>$request->contents,
        ]);
        return back();
    }
}

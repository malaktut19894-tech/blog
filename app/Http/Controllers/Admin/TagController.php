<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index(){
        $tags=Tag::get();
        return view('Admin.pages.tags',['tags'=>$tags]);
    }
    public function add(){
        return view('Admin.pages.add_tag');
}
    public function store(Request $request){
        Tag::create([
            'name'=>$request->name,
        ]);
        return redirect()->route('tags');
    }
}

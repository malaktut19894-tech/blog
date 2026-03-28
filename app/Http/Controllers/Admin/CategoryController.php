<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(){
        $categories=Category::get();
        return view('Admin.pages.categories',['categories'=>$categories]);
    }
    public function add(){
        return view('Admin.pages.add_category');
    }
    public function store(Request $request){
        $imagename=null;
        if($request->hasFile('image')){
            $imagename=time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads'),$imagename);
        }
        Category::create([
            'name'=>$request->name,
            'title'=>$request->title,
            'description'=>$request->description,
            'image'=>$imagename,
        ]);
        return redirect()->route('categories');
    }
    public function edit($id){
        $category=Category::find($id);
        return view('Admin.pages.edit_category',['category'=>$category]);
    }
    public function update($id,Request $request){
        $category=Category::find($id);
        if($request->hasFile('image')) {
            $imagename = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads'), $imagename);
        }else{
            $imagename=$category->image;
        }
        $category->update([
           'name'=>$request->name,
           'title'=>$request->title,
           'description'=>$request->description,
           'image'=>$imagename,
        ]);
        return redirect()->route('categories');
    }
}

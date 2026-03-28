<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(){
        $users=User::get();
        return view('Admin.pages.users',['users'=>$users]);
    }
   public function add(){
       return view('Admin.pages.add_user');
   }
   public function store(Request $request){
        User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>$request->password,
            'type'=>$request->type,
        ]);
        return redirect()->route('users');
   }
   public function edit($id){
        $user=User::findorfail($id);
        return view('Admin.pages.edit_user',['user'=>$user]);
   }
   public function update($id,Request $request){
       $user=User::findorfail($id);
       $user->update([
           'name'=>$request->name,
           'email'=>$request->email,
           'password'=>$request->password,
           'type'=>$request->type
       ]);
       return redirect()->route('users');
   }
   public function view($id){
       $user=User::findorfail($id);
       return view('Admin.pages.view_user',['user'=>$user]);
   }
   public function delete($id){
        $user=User::findorfail($id);
        $user->delete();
       return back()->with('success', 'User deleted successfully');
   }
}

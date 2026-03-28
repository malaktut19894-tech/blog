<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Front\HomeController as FrontHomeController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\Front\UserController as FrontUserController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Front\PostController as FrontPostController;
use App\Http\Controllers\Front\CommentController as FrontCommentController;
use App\Http\Controllers\Front\LikeController as FrontLikeController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\TagController as AdminTagController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/




Route::middleware('guest')->group(function (){
  Route::get('login',[AuthController::class,'login'])->name('login');
  Route::post('do_login',[AuthController::class,'dologin'])->name('do_login');
  Route::get('register',[AuthController::class,'register'])->name('register');
  Route::post('register_store',[FrontUserController::class,'register'])->name('register_store');
});
Route::middleware('auth')->group(function (){
    Route::get('/',[FrontHomeController::class,'index'])->name('home');
    Route::get('logout',[AuthController::class,'logout'])->name('logout');
    Route::get('view_post/{id}',[FrontPostController::class,'view'])->name('view_post');
    Route::post('comment_store',[FrontCommentController::class,'store'])->name('comment_store');
    Route::post('like_store/{id}',[FrontLikeController::class,'toggle'])->name('like_store');
    Route::get('client/posts',[FrontPostController::class,'index'])->name('client.posts');


Route::middleware([AdminMiddleware::class])->group(function (){
    Route::get('dashboard',[AdminDashboardController::class,'index'])->name('dashboard');
    Route::get('users',[AdminUserController::class,'index'])->name('users');
    Route::get('add_user',[AdminUserController::class,'add'])->name('add_user');
    Route::post('user_store',[AdminUserController::class,'store'])->name('user_store');
    Route::get('edit_user/{id}',[AdminUserController::class,'edit'])->name('edit_user');
    Route::post('user_update/{id}',[AdminUserController::class,'update'])->name('user_update');
    Route::get('view_user/{id}',[AdminUserController::class,'view'])->name('view_user');
    Route::delete('user_delete/{id}',[AdminUserController::class,'delete'])->name('user_delete');
    Route::get('posts',[AdminPostController::class,'index'])->name('posts');
    Route::get('add_post',[AdminPostController::class,'add'])->name('add_post');
    Route::post('post_store',[AdminPostController::class,'store'])->name('post_store');
    Route::get('edit_post/{id}',[AdminPostController::class,'edit'])->name('edit_post');
    Route::post('post_update/{id}',[AdminPostController::class,'update'])->name('post_update');
    Route::get('post_view/{id}',[AdminPostController::class,'view'])->name('post_view');
    Route::delete('post_delete/{id}',[AdminPostController::class,'delete'])->name('post_delete');
    Route::get('categories',[AdminCategoryController::class,'index'])->name('categories');
    Route::get('add_category',[AdminCategoryController::class,'add'])->name('add_category');
    Route::post('category_store',[AdminCategoryController::class,'store'])->name('category_store');
    Route::get('edit_category/{id}',[AdminCategoryController::class,'edit'])->name('edit_category');
    Route::post('update_category/{id}',[AdminCategoryController::class,'update'])->name('update_category');
    Route::get('tags',[AdminTagController::class,'index'])->name('tags');
    Route::get('add_tag',[AdminTagController::class,'add'])->name('add_tag');
    Route::post('tag_store',[AdminTagController::class,'store'])->name('tag_store');

});
});

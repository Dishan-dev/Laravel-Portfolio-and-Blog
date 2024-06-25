<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainBlogController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CommentController;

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
Auth::routes([
    'register' => false, // Allow registration
    'reset' => true, // Allow password reset
    'verify' => true, // Allow email verification
]);

Route::get('/', function () {
    return view('welcome');
});
Route::get('/about', function () {
    return view('about');
});
Route::get('/privacy', function () {
    return view('privacy');
});

Route::middleware(['guest:blog'])->group(function () {
    Route::get('/blog/register', [AuthController::class, 'showRegisterForm'])->name('blog.register');
    Route::get('/blog/login', [AuthController::class, 'showLoginForm'])->name('blog.login');
    Route::post('/blog/login', [AuthController::class, 'login']);
    Route::post('/blog/register', [AuthController::class, 'register'])->name('register');
});

Route::post('/message/store',[App\Http\Controllers\MessageController::class,'store'])->name('message.store');
Route::get('/admin/Users',[App\Http\Controllers\MessageController::class,'show'])->name('admin.Users');

Route::middleware(['auth:web', 'admin'])->group(function () {
    Route::view('/admin/createPost', 'admin.createPost')->name('admin.createPost');
    Route::view('/admin/managePost', 'admin.managePost')->name('admin.managePost');
    Route::view('/admin/mainBlog', 'admin.mainBlog')->name('admin.mainBlog');
    
    Route::get('/admin/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/mainBlog/store',[App\Http\Controllers\MainBlogController::class,'store'])->name('admin.mainBlog.store');
    Route::post('/admin/Blog/store',[App\Http\Controllers\BlogController::class,'store'])->name('admin.Blog.store');
    Route::get('/{id}/edit', [App\Http\Controllers\BlogController::class, 'edit'])->name('edit');
    Route::post('/{id}/update', [App\Http\Controllers\BlogController::class, 'update'])->name('update');
    Route::get('/{id}/delete', [App\Http\Controllers\BlogController::class, 'delete'])->name('delete');
    Route::get('/comments/{id}/delete', [App\Http\Controllers\CommentController::class, 'delete'])->name('delete');
    Route::get('/admin/managePost',[App\Http\Controllers\BlogController::class,'blog'])->name('admin.managePost');
    Route::get('/admin/blogUsers',[App\Http\Controllers\AuthController::class,'show'])->name('admin.blogUsers');
    Route::get('/admin/comments',[App\Http\Controllers\CommentController::class,'show'])->name('admin.comments');
    Route::get('/admin/dashboard', [App\Http\Controllers\DashboardController::class, 'Count'])->name('admin.dashboard');
    Route::post('/admin/mainBlog/create',[App\Http\Controllers\MainBlogController::class,'create'])->name('admin.mainBlog.create');
    Route::get('/{id}/Userview',[App\Http\Controllers\MessageController::class,'view'])->name('Userview');
    Route::get('/{id}/Userdelete',[App\Http\Controllers\MessageController::class,'delete'])->name('Userdelete');
    Route::post('/admin/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('admin.logout');

    

});


Route::get('/blog',[App\Http\Controllers\MainBlogController::class,'mainblog'])->name('blog');
Route::get('/blogs/{id}', [App\Http\Controllers\BlogController::class, 'show'])->name('blog.show');
Route::get('/mainblog/show', [App\Http\Controllers\MainBlogController::class, 'show'])->name('mainblog.show');
Route::post('/comments', [CommentController::class, 'store'])->name('comments.store');
Route::post('/mainblog/{id}/like', [App\Http\Controllers\MainBlogController::class, 'like'])->name('blog.like');
Route::post('/mainblog/{id}/dislike', [App\Http\Controllers\MainBlogController::class, 'dislike'])->name('blog.dislike');
Route::post('/blog/{id}/like', [App\Http\Controllers\BlogController::class, 'like'])->name('blog.like');
Route::post('/blog/{id}/dislike', [App\Http\Controllers\BlogController::class, 'dislike'])->name('blog.dislike');


Route::middleware(['auth:blog'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('blog.logout');
    
    // Add more routes that require authentication here
});

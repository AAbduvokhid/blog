<?php

use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/posts', function () {
    $posts = Post::with('user')
        ->withCount('comments')
        ->latest()
        ->get();
    return PostResource::collection($posts);
});
/*Route::get('/posts', function () {
    return Post::latest()->get();
});
Route::get("/posts/{post}", function (Post $post) {
    return $post;
});*/
//
//Route::get('/posts/{post}', function (Post $post) {
//    $post->load('user')->loadCount('comments');
//    return new PostResource($post);
//});

Route::get('/posts/{post}/', function (Post $post) {
    $post->load(['user', 'comments'])->loadCount('comments');
    return new PostResource($post);
});

<?php

use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;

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

Route::post("/login", function (Request $request) {
    $data = $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    $user = User::where("email", $data['email'])->first();

    if (!$user || !Hash::check($data['password'], $user->password)) {
        return response()->json(['message' => "Wrong email or password"], 401);
    }
    $token = $user->createToken("vue")->plainTextToken;
    return response()->json(['token' => $token]);
});
Route::post("/posts/{post}/comments", function (Post $post, Request $request) {

    $validated = $request->validate([
        'body' => 'required|string|max:500'
    ]);
    $post->comments()->create($validated);
    return (new PostResource($post))->response()->setStatusCode(201);

})->middleware('auth:sanctum');

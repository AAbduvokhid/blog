<?php

use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Gate;
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/posts', function () {
    $posts = Post::with('user')
        ->withCount('comments')
        ->latest()
        ->paginate(10);
    return PostResource::collection($posts);
});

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
    return response()->json(['token' => $token,'id'=>$user->id]);
});
Route::post("/posts/{post}/comments", function (Post $post, Request $request) {

    $validated = $request->validate([
        'body' => 'required|string|max:500'
    ]);
    $post->comments()->create($validated);
    $post->load('user', 'comments')->loadCount('comments');
    return (new PostResource($post))->response()->setStatusCode(201);

})->middleware('auth:sanctum');

Route::post('/register', function (Request $request) {
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:6',
    ]);

    $user = User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => Hash::make($data['password']),
    ]);

    $token = $user->createToken('vue')->plainTextToken;

    return response()->json(['token' => $token, 'id' => $user->id], 201);
});

Route::post('/logout', function (Request $request) {
    $request->user()->currentAccessToken()->delete();
    return response()->json(['message' => 'Logged out']);
})->middleware('auth:sanctum');


Route::post('/posts', function (Request $request) {
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'body' => 'required|string|max:500'
    ]);
    $post = $request->user()->posts()->create($validated);
    $post->load('user')->loadCount('comments');
    return (new PostResource($post))
        ->response()
        ->setStatusCode(201);

})->middleware('auth:sanctum');

Route::put('/posts/{post}/update', function (Request $request, Post $post) {
    Gate::authorize('update', $post);
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'body' => 'required|string|max:500'
    ]);

    $post->update($validated);
    return new PostResource($post->load('user')->loadCount('comments'));
})->middleware('auth:sanctum');

Route::delete('/posts/{post}/delete', function (Post $post) {
    Gate::authorize('delete', $post);
    $post->delete();
    return response()->noContent();
})->middleware('auth:sanctum');

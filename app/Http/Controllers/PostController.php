<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    public function index()
    {
        return view('posts.posts', [
            'posts' => Post::withCount('comments')->latest()->get()
        ]);
    }

    public function show(Post $post)
    {
        return view('posts.post', ['post' => $post]);
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string|max:500',
        ]);
        $post = auth()->user()->posts()->create($validated);
        // $post = Post::create($validated);

        return redirect()->route('posts.show', $post);
    }

    public function edit(Post $post)
    {
        //abort_if($post->user_id !== auth()->id(), 403);
        Gate::authorize('update', $post);
        return view('posts.edit', ['post' => $post]);
    }

    public function update(Request $request, Post $post)
    {
        Gate::authorize("update", $post);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string|max:500',
        ]);

        $post->update($validated);

        return redirect()->route('posts.show', $post);
    }

    public function destroy(Post $post)
    {
        Gate::authorize("delete", $post);
        $post->delete();

        return redirect()->route('posts.index');
    }
}

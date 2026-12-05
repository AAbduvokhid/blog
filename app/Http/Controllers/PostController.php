<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        return view("posts", [
            "posts" => Post::withCount("comments")->latest()->get()
        ]);
    }
    public function show(Post $post){
        return view("post", ["post"=>$post]);
    }
    public function create(){
        return view("posts.create");
    }
    public function store(Request $request){
     $validated=$request->validate([
            "title"=>"required|max:255",
            "body"=>"required|max:500"
        ]);
       $post= Post::create($validated);
        return redirect()->route("posts.show",$post);
    }
}

@extends('layouts.app')
@section('title',"Posts")
@section('content')
    <a href="{{route("posts.create")}}">New post</a>
    @foreach($posts as $post)
        <h1><a href="{{route("posts.show",$post)}}">{{$post->title}}</a></h1>
        <p>Comments number -> {{$post->comments_count}}</p>
        @auth
            @if($post->user_id===auth()->id())
                <a href="{{route("posts.edit",$post)}}">Edit</a>

                <form action="{{ route('posts.destroy',$post) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit">Delete</button>
                    @endif
                </form>
            @endauth
            @endforeach
            @endsection

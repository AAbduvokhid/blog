@extends('layouts.app')
@section('title',"Posts")
@section('content')

    @auth
        <a href="{{route("posts.create")}}">New post</a>
    @endauth

    @foreach($posts as $post)
        <h1><a href="{{route("posts.show",$post)}}">{{$post->title}}</a></h1>
        <p>Comments number -> {{$post->comments_count}}</p>

        @can('update',$post)
            <a href="{{route("posts.edit",$post)}}">Edit</a>
        @endcan

        @can('delete',$post)
            <form action="{{ route('posts.destroy',$post) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>

        @endcan
    @endforeach
@endsection

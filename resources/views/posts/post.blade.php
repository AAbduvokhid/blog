@extends("layouts.app")
@section('title',$post->title)
@section("content")
    <a href="{{route("posts.index")}}">Back to posts</a>
    <h1>By {{$post->user?->name ?? "Unknown author"}}</h1>
    <h3>{{$post->title}}</h3>
    <p>{{$post->body}}</p>
    Comments:
    @forelse($post->comments as $comment)
        <p>{{$comment->body}}</p>
    @empty
        <p>No comments yet</p>
    @endforelse
    @auth
        <form action="{{route("comments.store",$post)}}" method="POST">
            @csrf

            <textarea name="body">{{ old("body") }}</textarea>
            @error('body')
            <p>{{$message}}</p>
            @enderror

            <button type="submit">Send</button>
        </form>
    @endauth
    @guest
        <p><a href="{{ route('login') }}">Login</a> to write a comment.</p>
    @endguest
@endsection

@extends("layouts.app")
@section('title',"Edit Post")
@section("content")
<form action="{{route('posts.update',$post)}}" method="POST">
    @method('PUT')
    @csrf
    <input type="text" name="title" value="{{old('title',$post->title)}}">
    @error('title')
    <p>{{$message}}</p>
    @enderror
    <textarea name="body">{{old('body',$post->body)}}</textarea>
    @error('body')
    <p>{{$message}}</p>
    @enderror
    <button type="submit">Update</button>
</form>
@endsection

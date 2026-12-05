
@extends("layouts.app")
@section('title',"New post")
@section('content')
<form action="{{route("posts.store")}}" method="POST">
    @csrf
    <input type="text" name="title" value="{{old('title')}}">
    @error('title')
    <p>{{ $message }}</p>
    @enderror

    <textarea name="body">{{old('body')}}</textarea>
    @error('body')
    <p>{{$message}}</p>
    @enderror
    <button type="submit">Add</button>
</form>
@endsection

@extends("layouts.app")
@section("title","Login")
@section('content')
    <h1>Login</h1>
    <form action="{{ route('login.store') }}" method="POST">
        @csrf
        <input type="email" name="email" value="{{old('email')}}" placeholder="Email">
        @error('email') <p>{{$message}}</p> @enderror
        <input type="password" name="password" placeholder="Password">
        @error('password') <p>{{$message}}</p> @enderror
        <button type="submit">Login</button>
    </form>
@endsection

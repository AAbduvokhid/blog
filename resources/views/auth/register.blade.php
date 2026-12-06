@extends('layouts.app')
@section('title',"Register")
@section('content')
    <h1>Register </h1>
    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <input type="text" name="name" value="{{old('name')}}" placeholder="Name">
        @error('name') <p>{{$message }}</p> @enderror

        <input type="email" name="email" value="{{old('email')}}" placeholder="Email">
        @error('email') <p>{{$message }}</p> @enderror

        <input type="password" name="password" placeholder="Password">
        @error('password') <p>{{$message }}</p> @enderror

        <input type="password" name="password_confirmation" placeholder="Repeat password">

        <button type="submit">Register</button>

    </form>
@endsection

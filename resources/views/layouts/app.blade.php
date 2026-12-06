<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title',"My Blog")</title>
</head>
<body>
<nav>
    <ul>
        <li><a href="{{route('posts.index')}}">All Posts</a></li>
        @auth
            <li>{{auth()->user()->name}}</li>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @endauth
        @guest
            <li><a href="{{ route('login') }}">Login</a></li>
            <li><a href="{{ route('register') }}">Register</a></li>
        @endguest
    </ul>
</nav>


<main>@yield('content')</main>


</body>
</html>


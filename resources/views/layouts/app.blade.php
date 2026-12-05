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
    </ul>
</nav>
<main>@yield('content')</main>



</body>
</html>


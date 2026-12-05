<a href="{{route("posts.create")}}">New post</a>
@foreach($posts as $post)
    <h1><a href="{{route("posts.show",$post)}}">{{$post->title}}</a></h1>
    <p>Comments number -> {{$post->comments_count}}</p>

@endforeach

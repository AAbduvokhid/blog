@foreach($posts as $post)
    <h1>{{$post->title}}</h1>
    <p>Comments number -> {{$post->comments_count}}</p>

@endforeach

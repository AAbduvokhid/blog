<a href="{{route("posts.index")}}">Back to pots</a>
<h1>{{$post->title}}</h1>
<p>{{$post->body}}</p>
Comments:
@forelse($post->comments as $comment)
    <p>{{$comment->body}}</p>
@empty
    <p>No comments yet</p>
@endforelse



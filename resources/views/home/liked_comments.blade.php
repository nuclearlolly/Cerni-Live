@extends('home.layout')

@section('home-title')
    My Liked Comments
@endsection

@section('home-content')
    {!! breadcrumbs(['Liked Comments' => 'liked-comments']) !!}

    <h1>
        <img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        My Liked Comments
    </h1>

    <p>This is a list of comments you've liked or disliked. This list is not public, but users can see on the comment who has liked it.</p>
    <div class="p-2">
        {{-- Order user CommentLikes by when the comment was created inside the foreach --}}
        @php
            $comments = $user->commentLikes;
            $comments = $comments->sortByDesc(function ($comment) {
                return $comment->comment->created_at;
            });
        @endphp

        @foreach ($comments as $comment)
            <div class="card col-12 mb-2">
                @include('comments._perma_comments', ['comment' => $comment->comment, ($limit = 0), ($depth = 0)])
            </div>
        @endforeach
    </div>
@endsection

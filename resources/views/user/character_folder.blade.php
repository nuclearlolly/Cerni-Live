@extends('user.layout')

@section('profile-title')
    {{ $user->name }}'s {{ $folder->name }} Characters
@endsection

@section('profile-content')
    {!! breadcrumbs(['Users' => 'users', $user->name => $user->url, 'Characters' => $user->url . '/characters', $folder->name => '/' . $folder->name]) !!}

    <h1>
        <img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        {!! $user->displayName !!}'s {{ $folder->name }} Characters
    </h1>

    @if ($characters->count())
        <div class="card mb-3 inventory-category">
            <a href="{{ $folder->url }}">
                <h5 class="card-header inventory-header">
                    <span data-toggle="tooltip" title="{{ $folder->description }}">{{ $folder->name }}</span>
                </h5>
            </a>

            <div class="card-body inventory-body">
                <div class="row mb-2">
                    @foreach ($characters as $character)
                        <div class="col-md-3 col-6 text-center mb-2">
                            <div>
                                <a href="{{ $character->url }}"><img src="{{ $character->image->thumbnailUrl }}" class="img-thumbnail" alt="Thumbnail for {{ $character->fullName }}" /></a>
                            </div>
                            <div class="mt-1 h5">
                                @if (!$character->is_visible)
                                    <i class="fas fa-eye-slash"></i>
                                @endif {!! $character->displayName !!}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @else
        <p>No characters found.</p>
    @endif

@endsection

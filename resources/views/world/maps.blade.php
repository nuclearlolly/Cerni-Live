@extends('world.layout')

@section('title')
    Maps
@endsection

@section('content')
    {!! breadcrumbs(['World' => 'world', 'Maps' => 'world/maps']) !!}
    <h1><img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        Maps</h1>

    <p>Maps are here for record keeping only. Their interactive states must be used by admins on pages or other similar locations.</p>

    @foreach ($maps as $map)
        <div class="card mb-3">
            <div class="card-body">
                @include('world._map_entry', ['imageUrl' => $map->imageUrl, 'name' => $map->name, 'description' => $map->description, 'url' => $map->url])
            </div>
        </div>
    @endforeach

    <div class="text-center mt-4 small text-muted">{{ count($maps) }} result{{ count($maps) == 1 ? '' : 's' }} found.</div>
@endsection

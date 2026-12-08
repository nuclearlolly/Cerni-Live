@extends('world.layout')

@section('title')
    Weather Forecast
@endsection

@section('content')
    {!! breadcrumbs(['World' => 'world', 'Weather' => 'world/weathers', 'Weather Forecast' => 'world/forecast']) !!}
    <h1><img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        Weather Forecast</h1>


    <br>
    <h4>The weather is currently...</h4>
    @if ($weather)
        <div class="card mb-3">
            <div class="card-body">
                @include('world._weather_entry', [
                    'imageUrl' => $weather->imageUrl,
                    'name' => $weather->displayName,
                    'description' => $weather->parsed_description,
                    'searchUrl' => $weather->searchUrl,
                    'weather' => $weather,
                ])
            </div>
        </div>
    @else
        <p>Looks like we don't have any data for the weather at the moment... stay tuned!
        <p>
    @endif
    <h4>And the season is currently...</h4>
    @if ($season)
        <div class="card mb-3">
            <div class="card-body">
                @include('world._season_entry', ['name' => $season->name])
            </div>
        </div>
    @else
        <p>Looks like we don't have any data for the season at the moment... stay tuned!</p>
    @endif
@endsection

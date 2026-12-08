@extends('world.layout')

@section('world-title')
    Rarities
@endsection

@section('content')
    {!! breadcrumbs(['World' => 'world', 'Rarities' => 'world/rarities']) !!}
    <h1><img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        Rarities</h1>

    <div>
        {!! Form::open(['method' => 'GET', 'class' => 'form-inline justify-content-end']) !!}
        <div class="form-group mr-3 mb-3">
            {!! Form::text('name', Request::get('name'), ['class' => 'form-control']) !!}
        </div>
        <div class="form-group mb-3">
            {!! Form::submit('Search', ['class' => 'btn btn-primary']) !!}
        </div>
        {!! Form::close() !!}
    </div>

    {!! $rarities->render() !!}
    @foreach ($rarities as $rarity)
        <div class="card mb-3">
            <div class="card-body">
                @include('world._rarity_entry', [
                    'edit' => [
                        'object' => $rarity,
                        'title' => 'Rarity',
                    ],
                    'imageUrl' => $rarity->rarityImageUrl,
                    'name' => $rarity->displayName,
                    'description' => $rarity->parsed_description,
                    'searchItemsUrl' => $rarity->searchItemsUrl,
                    'searchFeaturesUrl' => $rarity->searchFeaturesUrl,
                    'searchCharactersUrl' => $rarity->searchCharactersUrl,
                ])
            </div>
        </div>
    @endforeach
    {!! $rarities->render() !!}

    <div class="text-center mt-4 small text-muted">{{ $rarities->total() }} result{{ $rarities->total() == 1 ? '' : 's' }} found.</div>
@endsection

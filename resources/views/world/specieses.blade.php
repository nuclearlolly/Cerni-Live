@extends('world.layout')

@section('world-title')
    Species
@endsection

@section('content')
    {!! breadcrumbs(['World' => 'world', 'Species' => 'world/species']) !!}
    <h1><img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        Species</h1>
    <div>
        {!! Form::open(['method' => 'GET', 'class' => '']) !!}
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="mb-2"><i class="fas fa-search text-green mr-2"></i>Quick Search</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        Species Name:
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-paw"></i></span>
                            </div>
                            {!! Form::text('name', Request::get('name'), ['class' => 'form-control', 'placeholder' => 'Name']) !!}
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        Sort:
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-list"></i></span>
                            </div>
                            {!! Form::select(
                                'sort',
                                [
                                    'standard' => 'Default Sorting',
                                    'standard-reverse' => 'Default Sorting (Reverse)',
                                    'alpha' => 'Sort Alphabetically (A-Z)',
                                    'alpha-reverse' => 'Sort Alphabetically (Z-A)',
                                    'newest' => 'Newest First',
                                    'oldest' => 'Oldest First',
                                ],
                                Request::get('sort') ?: 'standard',
                                ['class' => 'form-control'],
                            ) !!}
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    {!! Form::submit('Search', ['class' => 'btn btn-primary']) !!}
                </div>
                {!! Form::close() !!}
            </div>
        </div>
    </div>

    {!! $specieses->render() !!}
    @foreach ($specieses as $species)
        <div class="card mb-3">
            <div class="card-body">
                @include('world._species_entry', ['species' => $species])
            </div>
        </div>
    @endforeach
    {!! $specieses->render() !!}

    <div class="text-center mt-4 small text-muted">{{ $specieses->total() }} result{{ $specieses->total() == 1 ? '' : 's' }} found.</div>
@endsection

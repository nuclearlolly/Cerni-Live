@extends('world.layout')

@section('title')
    Collections
@endsection

@section('content')
    {!! breadcrumbs(['World' => 'world', 'Collections' => 'world/collections']) !!}
    <h1><img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        Collections</h1>
    <div>
        {!! Form::open(['method' => 'GET', 'class' => '']) !!}
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="mb-2"><i class="fas fa-search text-green mr-2"></i>Quick Search</h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        Collection Name:
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-folder"></i></span>
                            </div>
                            {!! Form::text('name', Request::get('name'), ['class' => 'form-control', 'placeholder' => 'Name']) !!}
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        Category:
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-list"></i></span>
                            </div>
                            {!! Form::select('collection_category_id', $categories, Request::get('collection_category_id'), ['class' => 'form-control']) !!}
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        Rarity:
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-gem"></i></span>
                            </div>
                            {!! Form::select('rarity_id', $rarities, Request::get('rarity_id') ?: 'none', ['class' => 'form-control']) !!}
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div class="form-inline mb-2 mb-md-0">
                        <span style="padding-right:8px;"> Sort: </span>
                        {!! Form::select(
                            'sort',
                            [
                                'alpha' => 'Sort Alphabetically (A-Z)',
                                'alpha-reverse' => 'Sort Alphabetically (Z-A)',
                                'newest' => 'Newest First',
                                'oldest' => 'Oldest First',
                            ],
                            Request::get('sort') ?: 'category',
                            ['class' => 'form-control'],
                        ) !!}
                    </div>
                    {!! Form::submit('Search', ['class' => 'btn btn-primary']) !!}
                </div>
                {!! Form::close() !!}
            </div>
        </div>
    </div>

    {!! $collections->render() !!}
    <div class="row">
        @foreach ($collections as $collection)
            <div class="col-md-6 mb-6">
                <div class="card h-100">
                    @include('world.collections._collection_entry', ['collection' => $collection, 'imageUrl' => $collection->imageUrl, 'name' => $collection->displayName, 'description' => $collection->parsed_description])
                </div>
            </div>
        @endforeach
    </div>
    {!! $collections->render() !!}

    <div class="text-center mt-4 small text-muted">{{ $collections->total() }} result{{ $collections->total() == 1 ? '' : 's' }} found.</div>
@endsection

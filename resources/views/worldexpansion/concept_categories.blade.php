@extends('worldexpansion.layout')

@section('title')
    Concept Categories
@endsection

@section('content')
    {!! breadcrumbs(['World' => 'world', 'Concept Categories' => 'world/concept-categories']) !!}
    <h1><img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        Concept Categories</h1>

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

    {!! $categories->render() !!}
    <div class="row mx-0">
        @foreach ($categories as $category)
            <div class="col-12 col-md-4 mb-3">
                <div class="card mb-3 p-3 h-100">
                    <div class="world-entry-image">
                        @isset($category->thumb_extension)
                            <a href="{{ $category->thumbUrl }}" data-lightbox="entry" data-title="{{ $category->name }}"><img src="{{ $category->thumbUrl }}" class="world-entry-image mb-3 mw-100" /></a>
                        @endisset
                    </div>
                    <h3>
                        {!! $category->displayName !!}
                        @if (isset($category->searchUrl) && $category->searchUrl)
                            <a href="{{ $category->searchUrl }}" class="world-entry-search text-muted float-right"><i class="fas fa-search"></i></a>
                        @endif
                    </h3>
                    <div class="world-entry-text">
                        {!! $category->summary !!}
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    {!! $categories->render() !!}

    <div class="text-center mt-4 small text-muted">{{ $categories->total() }} result{{ $categories->total() == 1 ? '' : 's' }} found.</div>
@endsection

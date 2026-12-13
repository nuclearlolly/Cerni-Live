@extends('prompts.layout')

@section('prompts-title')
    Prompt Categories
@endsection

@section('content')
    {!! breadcrumbs(['Prompts' => 'prompts', 'Prompt Categories' => 'prompts/prompt-categories']) !!}
    <h1><img class="img-fluid" style="max-width:40px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716169_vhqVbYs0ZYhd3Fk.webp"> Prompt Categories</h1>
    {!! Form::open(['method' => 'GET', 'class' => '']) !!}
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="mb-2"><i class="fas fa-search text-green mr-2"></i>Quick Search</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    Category Name:
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                        </div>
                        {!! Form::text('name', Request::get('name'), ['class' => 'form-control', 'placeholder' => 'Name']) !!}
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
        </div>
        {!! Form::close() !!}
    </div>

    {!! $categories->render() !!}
    @foreach ($categories as $category)
        <div class="card mb-3">
            <div class="card-body">
                @include('prompts._entry', [
                    'edit' => ['object' => $category, 'title' => 'Category'],
                    'category' => $category,
                ])
            </div>
        </div>
    @endforeach
    {!! $categories->render() !!}

    <div class="text-center mt-4 small text-muted">{{ $categories->total() }} result{{ $categories->total() == 1 ? '' : 's' }} found.</div>
@endsection

blade
@extends('world.layout')

@section('title')
    Borders
@endsection

@section('content')
    @php
        $rarities = $rarities ?? ['none' => 'All Rarities'] + \App\Models\Rarity::orderBy('sort', 'DESC')->pluck('name', 'id')->toArray();
    @endphp

    {!! breadcrumbs(['World' => 'world', 'User Borders' => 'world/borders']) !!}
    <h1><img class="img-fluid" style="max-width:40px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716169_vhqVbYs0ZYhd3Fk.webp"> Borders</h1>

    <div>
        {!! Form::open(['method' => 'GET', 'class' => '']) !!}
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="mb-3"><i class="fas fa-search text-green mr-2"></i>Quick Search</h5>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        Border Name:
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-award"></i></span>
                            </div>
                            {!! Form::text('name', Request::get('name'), ['class' => 'form-control', 'placeholder' => 'Name']) !!}
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        Category:
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-list"></i></span>
                            </div>
                            {!! Form::select('border_category_id', $categories, Request::get('border_category_id'), [
                                'class' => 'form-control',
                            ]) !!}
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        Rarity:
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-gem"></i></span>
                            </div>
                            {!! Form::select('rarity_id', $rarities, Request::get('rarity_id') ?: 'none', ['class' => 'form-control']) !!}
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        Type:
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-paperclip"></i></span>
                            </div>
                            {!! Form::select('is_default', $is_default, Request::get('is_default'), ['class' => 'form-control']) !!}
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
                                'category' => 'Sort by Category',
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

    {!! $borders->render() !!}

    @foreach ($borders as $border)
        <div class="card mb-3">
            <div class="card-body p-2 p-md-3">
                @include('world._border_entry', ['border' => $border])
            </div>
        </div>
    @endforeach

    {!! $borders->render() !!}

    <div class="text-center mt-4 small text-muted">
        {{ $borders->total() }} result{{ $borders->total() == 1 ? '' : 's' }} found.
    </div>
@endsection

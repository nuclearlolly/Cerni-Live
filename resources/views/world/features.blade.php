@extends('world.layout')

@section('world-title')
    Traits
@endsection

@section('content')
    {!! breadcrumbs(['World' => 'world', 'Traits' => 'world/traits']) !!}
    <h1><img class="img-fluid" style="max-width:40px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716169_vhqVbYs0ZYhd3Fk.webp"> Traits</h1>
    <div>
        {!! Form::open(['method' => 'GET', 'class' => '']) !!}
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="mb-3"><i class="fas fa-search text-green mr-2"></i>Quick Search</h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        Prompt Name:
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-tasks"></i></span>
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
                            {!! Form::select('feature_category_id', $categories, Request::get('feature_category_id'), ['class' => 'form-control']) !!}
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        Rarity
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-gem"></i></span>
                            </div>
                            {!! Form::select('rarity_id', $rarities, Request::get('rarity_id'), ['class' => 'form-control']) !!}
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
                                'rarity-reverse' => 'Sort by Rarity (Common to Rare)',
                                'rarity' => 'Sort by Rarity (Rare to Common)',
                                'species' => 'Sort by Species',
                                'subtypes' => 'Sort by Subtype',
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


    {!! $features->render() !!}
    @foreach ($features as $feature)
        <div class="card mb-3">
            <div class="card-body">
                @include('world._feature_entry', ['feature' => $feature])
            </div>
        </div>
    @endforeach
    {!! $features->render() !!}

    <div class="text-center mt-4 small text-muted">{{ $features->total() }} result{{ $features->total() == 1 ? '' : 's' }} found.</div>
@endsection

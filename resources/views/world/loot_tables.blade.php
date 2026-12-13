@extends('world.layout')

@section('title')
    Loot Tables
@endsection

@section('content')
    {!! breadcrumbs(['World' => 'world', 'Loot' => 'world/loot-tables']) !!}
    <h1><img class="img-fluid" style="max-width:40px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716169_vhqVbYs0ZYhd3Fk.webp"> Loot Tables</h1>
    <div>
        {!! Form::open(['method' => 'GET', 'class' => '']) !!}
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="mb-2"><i class="fas fa-search text-green mr-2"></i>Quick Search</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        Loot Name:
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-coins"></i></span>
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
                                    'alpha' => 'Sort Alphabetically (A-Z)',
                                    'alpha-reverse' => 'Sort Alphabetically (Z-A)',
                                    'newest' => 'Newest First',
                                    'oldest' => 'Oldest First',
                                ],
                                Request::get('sort') ?: 'category',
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

    {!! $tables->render() !!}
    @foreach ($tables as $table)
        <div class="card mb-3">
            <div class="card-body">
                @include('world._loot_table_entry', ['name' => $table->name, 'loot' => $table->loot])
            </div>
        </div>
    @endforeach
    {!! $tables->render() !!}

    <div class="text-center mt-4 small text-muted">{{ $tables->total() }} result{{ $tables->total() == 1 ? '' : 's' }} found.</div>
@endsection

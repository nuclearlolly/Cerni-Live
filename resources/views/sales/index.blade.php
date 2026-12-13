@extends('sales.layout')

@section('title')
    Site Sales
@endsection

@section('sales-content')
    {!! breadcrumbs(['Site Sales' => 'sales']) !!}
    <h1><img class="img-fluid" style="max-width:40px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716169_vhqVbYs0ZYhd3Fk.webp"> Site Sales</h1>

    {!! Form::open(['method' => 'GET', 'class' => '']) !!}
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="mb-2"><i class="fas fa-search text-green mr-2"></i>Quick Search</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    Sale Name:
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-shopping-cart"></i></span>
                        </div>
                        {!! Form::text('title', Request::get('title'), ['class' => 'form-control', 'placeholder' => 'Name']) !!}
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    Status:
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-list"></i></span>
                        </div>
                        {!! Form::select('is_open', ['1' => 'Open', '0' => 'Closed'], Request::get('is_open'), ['class' => 'form-control', 'placeholder' => 'Status']) !!}
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div class="form-inline mb-2 mb-md-0">
                    <span style="padding-right:8px;"> Sort: </span>
                    {!! Form::select(
                        'sort',
                        [
                            'bump-reverse' => 'Updated Newest',
                            'bump' => 'Updated Oldest',
                            'newest' => 'Created Newest',
                            'oldest' => 'Created Oldest',
                            'alpha' => 'Sort Alphabetically (A-Z)',
                            'alpha-reverse' => 'Sort Alphabetically (Z-A)',
                        ],
                        Request::get('sort') ?: 'bump-reverse',
                        ['class' => 'form-control'],
                    ) !!}
                </div>
                {!! Form::submit('Search', ['class' => 'btn btn-primary']) !!}
            </div>
            {!! Form::close() !!}
        </div>
    </div>

    @if (count($saleses))
        {!! $saleses->render() !!}
        @foreach ($saleses as $sales)
            @include('sales._sales', ['sales' => $sales, 'page' => false])
        @endforeach
        {!! $saleses->render() !!}
    @else
        <div>No sales posts yet.</div>
    @endif
@endsection

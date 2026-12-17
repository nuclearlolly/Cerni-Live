@extends('news.layout')

@section('title')
    Site News
@endsection

@section('news-content')
    {!! breadcrumbs(['Site News' => 'news']) !!}
    <h1><img class="img-fluid" style="max-width:40px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716169_vhqVbYs0ZYhd3Fk.webp"> Site News</h1>

    {!! Form::open(['method' => 'GET', 'class' => '']) !!}
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="mb-2"><i class="fas fa-search text-green mr-2"></i>Quick Search</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    News Name:
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-newspaper"></i></span>
                        </div>
                        {!! Form::text('title', Request::get('title'), ['class' => 'form-control', 'placeholder' => 'Name']) !!}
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

    @if (count($newses))
        {!! $newses->render() !!}
        @foreach ($newses as $news)
            @include('news._news', ['news' => $news, 'page' => false])
        @endforeach
        {!! $newses->render() !!}
    @else
        <div>No news posts yet.</div>
    @endif
@endsection

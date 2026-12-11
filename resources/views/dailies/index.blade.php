@extends('dailies.layout')

@section('dailies-title')
    Daily Index
@endsection

@section('dailies-content')
    {!! breadcrumbs([ucfirst(__('dailies.dailies')) => ucfirst(__('dailies.dailies'))]) !!}

    <h1>
        <img class="img-fluid" style="max-width:40px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716169_vhqVbYs0ZYhd3Fk.webp"> {{ ucfirst(__('dailies.dailies')) }}
    </h1>

    <div class="row shops-row">
        @foreach ($dailies as $daily)
            <div class="col-md-3 col-6 mb-3 text-center">
                @if ($daily->has_image)
                    <div class="daily-image">
                        <a href="{{ $daily->url }}"><img src="{{ $daily->dailyImageUrl }}" alt="{{ $daily->name }}" /></a>
                    </div>
                @endif
                <div class="daily-name mt-1">
                    <a href="{{ $daily->url }}" class="h5 mb-0">{{ $daily->name }}</a>
                </div>
            </div>
        @endforeach
    </div>
@endsection

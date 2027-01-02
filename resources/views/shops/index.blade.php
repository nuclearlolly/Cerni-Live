@extends('shops.layout')

@section('shops-title')
    Shop Index
@endsection

@section('shops-content')
    {!! breadcrumbs(['Shops' => 'shops']) !!}

    <h1>
        <img class="img-fluid" style="max-width:40px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716169_vhqVbYs0ZYhd3Fk.webp"> Shops
    </h1>

    <div class="row shops-row justify-content-center">
        @foreach ($shops as $shop)
            @if ($shop->is_staff)
                @if (Auth::check() && Auth::user()->isstaff)
                    @include('shops._shop')
                @endif
            @else
                @include('shops._shop')
            @endif
        @endforeach
        {{--
        <div class="col-md-3 col-6 mb-3 text-center">
            <div class="shop-image">
                <a href="{{ url('shops/donation-shop') }}"><img src="{{ asset('images/donation_shop.png') }}" /></a>
            </div>
            <div class="shop-name mt-1">
                <a href="{{ url('shops/donation-shop') }}" class="h5 mb-0">Charity</a>
            </div>
        </div>
        --}}
    </div>

    @if (count($convertOptions))
        <h3>Convert Currency</h3>
        <div class="card">
            <div class="card-body">
                <p>Converting currency is a way to exchange one currency for another. The conversion rates are set by the site administrators and may change over time.</p>
                {!! Form::open(['url' => 'bank/convert']) !!}
                <div class="form-group">
                    <div class="row">
                        <div class="col-md-6">
                            {!! Form::label('currency_id', 'Currency to Convert:') !!}
                            {!! Form::select('currency_id', $convertOptions, null, ['class' => 'form-control', 'placeholder' => 'Select Currency', 'id' => 'convert-currency']) !!}
                        </div>
                    </div>
                </div>
                <div class="form-group" id="convert-currency-form">
                </div>

                <div class="text-right">
                    {!! Form::submit('Convert', ['class' => 'btn btn-primary']) !!}
                </div>
            </div>
        </div>
        {!! Form::close() !!}
    @endif
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $('#convert-currency').on('change', function() {
                let currencyId = $(this).val();

                if (currencyId) {
                    $.ajax({
                        url: '{{ url('bank/convert') }}/' + currencyId,
                        type: 'GET',
                        success: function(data) {
                            $('#convert-currency-form').html(data);
                        }
                    });
                }
            });
        });
    </script>
@endsection

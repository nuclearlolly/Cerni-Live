@extends('home.layout')

@section('home-title')
    Bank
@endsection

@section('home-content')
    {!! breadcrumbs(['Bank' => 'bank']) !!}

    <h1>
        <img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        Bank
    </h1>

    <h3>Currencies</h3>
    @foreach (Auth::user()->getCurrencies(true, true) as $category => $currencies)
        <div class="card mb-2">
            @if ($currencies->first()->category)
                <div class="card-header">
                    <h5 class="mb-0">{!! $currencies->first()->category->displayName !!}</h5>
                </div>
            @endif
            <ul class="list-group list-group-flush">
                @foreach ($currencies as $currency)
                    <li class="list-group-item">
                        <div class="row">
                            <div class="col-lg-2 col-md-3 col-6 text-right">
                                <strong>
                                    <a href="{{ $currency->url }}">
                                        {{ $currency->name }}
                                        @if ($currency->abbreviation)
                                            ({{ $currency->abbreviation }})
                                        @endif
                                    </a>
                                </strong>
                            </div>
                            <div class="col-lg-10 col-md-9 col-6">
                                {{ $currency->quantity }} @if ($currency->has_icon)
                                    {!! $currency->displayIcon !!}
                                @endif
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    @endforeach
    <div class="text-right mb-4">
        <a href="{{ url(Auth::user()->url . '/currency-logs') }}">View logs...</a>
    </div>

    @if (count($convertOptions))
        <h3>Convert Currency</h3>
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

        {!! Form::close() !!}

        <hr />
    @endif

    @if ($canTransfer || (Auth::check() && Auth::user()->hasPower('edit_inventories')))
        <h3>{!! !$canTransfer ? '[ADMIN] ' : '' !!} Transfer Currency</h3>
        <p>If you are transferring currency as part of a trade for on-site resources (items, currency, characters), using the <a href="{{ url('trades/open') }}">trade system</a> is recommended instead to protect yourself from being scammed.</p>
        {!! Form::open(['url' => 'bank/transfer']) !!}
        <div class="form-group">
            {!! Form::label('user_id', 'Recipient') !!}
            {!! Form::select('user_id', $userOptions, null, ['class' => 'form-control']) !!}
        </div>
        <div class="form-group">
            <div class="row">
                <div class="col-md-6">
                    {!! Form::label('quantity', 'Quantity') !!}
                    {!! Form::text('quantity', null, ['class' => 'form-control']) !!}
                </div>
                <div class="col-md-6">
                    {!! Form::label('currency_id', 'Currency') !!}
                    {!! Form::select('currency_id', $currencyOptions, null, ['class' => 'form-control', 'placeholder' => 'Select Currency']) !!}
                </div>
            </div>
        </div>
        <div class="text-right">
            {!! Form::submit('Transfer', ['class' => 'btn btn-primary']) !!}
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

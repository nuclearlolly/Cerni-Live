@extends('dailies.layout')

@section('dailies-title')
    {{ $daily->name }}
@endsection

@section('dailies-content')
    {!! breadcrumbs([ucfirst(__('dailies.dailies')) => __('dailies.dailies'), $daily->name => $daily->url]) !!}

    <h1>
        <img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        {{ $daily->name }}
    </h1>
    @php $isDisabled = (isset($cooldown) || !Auth::user() || ($daily->currency_id != null && Auth::user()->getCurrencies(true)->where('id', $daily->currency_id)->first()->quantity < $daily->fee)) @endphp


    @if ($daily->currency)
        <h4>
            <span class="badge badge-warning"><i class="fas fa-exclamation-triangle"></i> This {{ __('dailies.daily') }} takes a {!! $daily->currency->display($daily->fee) !!} fee to play!</span>
            @if (Auth::user() && Auth::user()->getCurrencies(true)->where('id', $daily->currency_id)->first()->quantity < $daily->fee)
                <span class="badge badge-secondary"><i class="fas fa-exclamation-triangle"></i> You do not have enough currency to play.</span>
            @endif
        </h4>
    @endif


    @if ($daily->type == 'Wheel' && $daily->wheel)
        @include('dailies._wheel_daily', ['wheel' => $daily->wheel])
    @endif
    @if ($daily->type == 'Button')
        @include('dailies._button_daily')
    @endif
@endsection

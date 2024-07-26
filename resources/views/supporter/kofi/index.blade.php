@extends('home.layout')

@section('home-title')
    Ko-Fi Supporter Page
@endsection

@section('home-content')

    {!! breadcrumbs(['Supporter' => 'supporter', 'Ko-Fi' => 'supporter/ko-fi']) !!}

    <h1>
        <i class="fas fa-coffee"></i> Ko-Fi
    </h1>

    <p>Ko-Fi tracks donations, subscriptions and shop purchases through email. You will need to have the same email on Ko-Fi as you do on this website in order for your Ko-Fi contributions to be counted.</p>
    <p>Here you can see your current tier, and your current rewards, if any.</p>

    <div>
        <h4>{{ $month }} Ko-Fi Subscription Rewards:</h4>
        <p>
            Note that if you claim your rewards, and then increase your tier, you will not be able to claim the new rewards you are eligible for.
        </p>
        <div class="card">
            <div class="card-body text-center">
                <table class="table table-sm category-table mb-0">
                    <thead>
                        <tr>
                            <th>Reward</th>
                            <th>Quantity</th>
                            <th>Tier</th>
                            <th>Can Claim?</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (!count($rewards))
                            <tr>
                                <td colspan="4">
                                    <div class="alert alert-info">
                                        There are no rewards for this month.
                                    </div>
                                </td>
                            </tr>
                        @else
                            @foreach ($rewards as $reward)
                                <tr>
                                    <td>
                                        {!! $reward->reward->displayName !!}
                                    </td>
                                    <td>
                                        {!! $reward->quantity !!}
                                    </td>
                                    <td>
                                        @if ($reward->tier)
                                            {{ config('lorekeeper.settings.currency_symbol') }}{{ $reward->tier }} Tier
                                        @else
                                            All Tiers
                                        @endif
                                    </td>
                                    <td>
                                        {{-- if tiered but not locked --}}
                                        @if ($reward->tier && !$reward->lock_tier)
                                            @if ($subscription && $subscription->data['amount'] >= $reward->tier)
                                                <div class="text-success"><i class="fas fa-check"></i></div>
                                            @else
                                                <div class="text-danger"><i class="fas fa-times"></i></div>
                                            @endif
                                            {{-- if tiered and locked (aka must exactly match tier) --}}
                                        @elseif($reward->tier && $reward->lock_tier)
                                            @if ($subscription && $subscription->data['amount'] == $reward->tier)
                                                <div class="text-success"><i class="fas fa-check"></i></div>
                                            @else
                                                <div class="text-danger"><i class="fas fa-times"></i></div>
                                            @endif
                                        @else
                                            <div class="text-success"><i class="fas fa-check"></i></div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            @if (!$subscription)
                                <div class="alert alert-warning">You cannot currently claim these rewards.</div>
                            @elseif($subscription->has_claimed)
                                <div class="alert alert-info">You have already claimed these rewards.</div>
                            @else
                                {!! Form::open(['url' => 'supporter/ko-fi/subscription-claim']) !!}

                                {!! Form::button('Claim Rewards', ['class' => 'btn btn-primary mb-3', 'type' => 'submit']) !!}

                                {!! Form::close() !!}
                            @endif
                        @endif
                </table>
            </div>
        </div>
    </div>

    <hr class="my-3">

    <h3>Ko-fi Logs</h3>
    <p>
        Here you can see all of your support logs from Ko-Fi.
        <br>
        You can see the type of support, the amount, and the date.
    </p>
    <div>
        {!! Form::open(['method' => 'GET']) !!}

        <div class="form-inline justify-content-end mb-3">
            <div class="form-group mr-3">
                {!! Form::label('type', 'Type: ', ['class' => 'mr-2']) !!}
                {!! Form::select('type', ['' => 'All', 'donation' => 'Donation', 'subscription' => 'Subscription', 'shop' => 'Shop'], Request::get('type'), ['class' => 'form-control']) !!}
            </div>
            {!! Form::submit('Search', ['class' => 'btn btn-primary']) !!}
        </div>
        {!! Form::close() !!}
    </div>

    {!! $kofis->render() !!}
    <div class="card text-center mb-3">
        <table class="table table-sm category-table mb-0">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Data</th>
                    <th>Time</th>
                    <th>Claim</th>
                </tr>
            </thead>
            <tbody>
                @if (!count($kofis))
                    <tr>
                        <td colspan="4">
                            <div class="alert alert-info mb-0">
                                There are no logs to display.
                            </div>
                        </td>
                    </tr>
                @else
                    @foreach ($kofis as $log)
                        <tr>
                            <td>
                                {{ $log->type }}
                            </td>
                            <td>
                                {!! $log->displayData() !!}
                            </td>
                            <td>
                                {!! $log->created_at->diffForHumans() !!}
                            </td>
                            <td>
                                @if ($log->has_claimed)
                                    <div class="text-success"><i class="fas fa-check"></i></div>
                                @else
                                    <div class="text-danger row col-6 text-center mx-auto">
                                        <div class="col-md-6">
                                            <i class="fas fa-times"></i>
                                        </div>
                                        <div class="col-md-6">
                                            {!! Form::open(['url' => 'supporter/ko-fi/'.$log->id]) !!}

                                            {!! Form::submit('Claim', ['class' => 'btn btn-primary btn-sm']) !!}
            
                                            {!! Form::close() !!}
                                        </div>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @endif
        </table>
    </div>
    {!! $kofis->render() !!}
@endsection

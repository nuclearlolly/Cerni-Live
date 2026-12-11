@extends('home.layout')

@section('home-title')
    Patreon Supporter Pagee
@endsection

@section('home-content')
    {!! breadcrumbs(['Supporter' => 'supporter', 'Patreon' => 'patreon']) !!}

    <h1>
        <i class="fab fa-patreon"></i> Patreon
    </h1>

    @if (!$patreon)
        <div class="text-center">
            <div class="alert alert-info">
                <h4>Your Patreon account is not currently linked.</h4>
            </div>
            <a href="{{ $href }}" class="btn-info btn text-white">Link your Patreon!</a>
        </div>
    @elseif ($patreon && $patreon->access_token)
        @if ($patreon->allow_login)
            <div class="alert alert-warning">
                Your access tokens for Patreon have expired, please login again. You will not be able to claim rewards until you do so.
                <a href="{{ $href }}" class="btn-dark btn text-white mb-3 float-right">Login to Patreon</a>
            </div>
        @else
            <div class="alert alert-success">
                Your patreon account is currently linked.
            </div>
        @endif
        <div class="row mb-3">
            <div class="col-2">
                <h1>
                    @if ($patreon->avatar)
                        {!! $patreon->avatar !!}
                    @endif
                </h1>
            </div>
            <div class="col-10">
                <div class="mb-1">
                    <div class="row">
                        <div class="col-4">
                            <h5>Joined:</h5>
                        </div>
                        <div class="col-6">{!! $patreon->pledge_start ? pretty_date($patreon->pledge_start) : 'Unknown' !!}
                            @if (!$patreon->last_refresh)
                                <a href="#" data-toggle="tooltip" title="Refresh" class="badge badge-success float-right refresh p-2"><i class="fas fa-sync-alt"></i></a>
                            @elseif(Carbon\Carbon::parse($patreon->last_refresh)->addDay() <= Carbon\Carbon::now())
                                <a href="#" data-toggle="tooltip" title="Refresh" class="badge badge-success float-right refresh p-2"><i class="fas fa-sync-alt"></i></a>
                            @else
                                <span class="badge badge-danger float-right p-2">
                                    You cannot refresh yet, can refresh in {!! pretty_date(Carbon\Carbon::parse($patreon->last_refresh)->addDay()) !!}
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4">
                            <h5>Membership:</h5>
                        </div>
                        <div class="col-6">
                            ${{ number_format($patreon->membership / 100, 2) }} {!! add_help('This is how much your last payment was, but does not neccessarily reflect your current tier.') !!}
                            @if (isset($patreon->data['data']['is_monthly']) && $patreon->data['data']['is_monthly'])
                                <span class="badge badge-primary p-1 ml-1">Monthly</span>
                            @else
                                <span class="badge badge-primary p-1 ml-1">
                                    Yearly (${{ $patreon->tier() }} Tier)
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4">
                            <h5>Membership Status:</h5>
                        </div>
                        <div class="col-6">
                            <div class="text-{{ $patreon->patron_status == 'active_patron' ? 'success' : 'danger' }}">
                                {!! ucwords(str_replace('_', ' ', $patreon->patron_status)) !!}
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4">
                            <h5>Last Payment Status: {!! add_help('This is the status of your last payment, not necessarily the current month.') !!}</h5>
                        </div>
                        <div class="col-6">
                            <div class="text-{{ $patreon->last_charge_status == 'Paid' ? 'success' : 'danger' }}">
                                {!! $patreon->last_charge_status !!}
                                <span class="badge badge-primary p-1 ml-1"> {!! $patreon->last_charge_date ? '(' . pretty_date($patreon->last_charge_date) . ')' : '' !!}</span>
                            </div>
                        </div>
                    </div>
                    @if ($patreon->last_charge_status != 'Paid' || !$patreon->checkIfDatePaid)
                        <div class="alert alert-danger">
                            You are currently not eligible for this month's rewards. If this is a mistake, please press the refresh. You may refresh once every 24 hours.
                            <br /><b>Reason:</b> {!! $patreon->last_charge_status != 'Paid' ? 'Your last payment was not successful.' : 'You have not paid for this month.' !!}
                        </div>
                    @endif
                </div>
            </div>
        </div>
        @if ($patreon->patron_status == 'active_patron')
            <hr class="width: 70%;">
            <div class="container text-center">
                <h4>{{ $month }} rewards:</h4>
                <p>
                    Note that if you claim your rewards, and then increase your tier, you will not be able to claim the new rewards you are eligible for.
                </p>
                <div class="card">
                    <div class="card-body text-center">
                        <table class="table table-sm category-table">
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
                                                @if ($reward->tier && !$reward->lock_tier)
                                                    @if ($patreon->tier() >= $reward->tier)
                                                        <div class="text-success"><i class="fas fa-check"></i></div>
                                                    @else
                                                        <div class="text-danger"><i class="fas fa-times"></i></div>
                                                    @endif
                                                @elseif($reward->tier && $reward->lock_tier)
                                                    @if ($patreon->tier() == $reward->tier)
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
                                    @if ($patreon->last_charge_status != 'Paid' || !$patreon->checkIfDatePaid || $patreon->allow_login)
                                        <div class="alert alert-warning">You cannot currently claim these rewards.</div>
                                    @elseif($patreon->has_claimed)
                                        <div class="alert alert-info">You have already claimed these rewards.</div>
                                    @else
                                        {!! Form::open(['url' => 'supporter/patreon/claim']) !!}

                                        {!! Form::button('Claim Rewards', ['class' => 'btn btn-primary mb-3', 'type' => 'submit']) !!}

                                        {!! Form::close() !!}
                                    @endif
                                @endif
                        </table>
                    </div>
                </div>
            </div>
        @else
            <div class="alert alert-warning">
                You are not currently an active patron, you cannot claim rewards.
            </div>
        @endif
    @else
        <div class="text-center">
            <div class="alert alert-info">
                <h4>Your Patreon account is not currently linked correctly, please link again!</h4>
            </div>
            <a href="{{ $href }}" class="btn-info btn text-white">Link your Patreon!</a>
        </div>
    @endif
@endsection

@section('scripts')
    @parent
    <script>
        $(document).ready(function() {
            $('.refresh').on('click', function(e) {
                e.preventDefault();
                loadModal("{{ url('supporter/patreon/refresh') }}", 'Refresh Details?');
            });
        });
    </script>
@endsection

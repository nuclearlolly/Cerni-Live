@extends('admin.layout')

@section('admin-title')
    Rewards
@endsection

@section('admin-content')
    {!! breadcrumbs(['Admin Panel' => 'admin', 'Rewards' => 'admin/supporter/rewards']) !!}

    <div class="card mb-3">
        <h1 class="card-header">Rewards</h1>
        <div class="card-body">
            <a data-toggle="collapse" href="#supporter-rank" role="button" aria-expanded="false" aria-controls="supporter-rank">
                <h3>Supporter Rank <i class="fas fa-caret-down"></i></h3>
            </a>
            <div class="collapse" id="supporter-rank">
                <p>
                    Supporter rank is given to all users who have pledged to the Patreon or are subsribed on Ko-Fi, as long as their current rank does not outrank it.
                    <br />If their rank does outrank it, they will keep their current rank, however the supporter icon will be displayed next to their name.
                    <br />This rank is given to all users who have pledged, regardless of the amount pledged.
                    <br />Currently, supporter ranks {{ config('lorekeeper.supporters.supporter_rank_reset') ? 'are' : 'are not' }} reset if a user stops pledging.
                    <br />
                <h5><b>Current Supporter Rank:</b> {!! $rank ? $rank->displayName : 'None' !!}</h5>
                </p>
            </div>

            <hr />

            <a data-toggle="collapse" href="#subs" role="button" aria-expanded="false" aria-controls="subs">
                <h3>Monthly Subscription Rewards <i class="fas fa-caret-down"></i></h3>
            </a>

            <div class="collapse" id="subs">
                <h4>Current month: {{ Carbon\Carbon::now()->format('F') }}</h4>
                <p>
                    You can edit rewards by what month they are in.
                    <br />You can also create "repeated" rewards that will be given out every month.
                </p>

                <div class="text-right mb-3">
                    <a class="btn btn-primary" href="{{ url('admin/supporter/rewards/create') }}"><i class="fas fa-plus"></i> Create New Rewards</a>
                </div>

                <h4>This month's rewards:</h4>
                @if (!count($rewardsNow))
                    <p>No rewards found.</p>
                @else
                    <div class="card">
                        <div class="card-body text-center">
                            <h5>{{ Carbon\Carbon::now()->format('F') }} Rewards</h5>
                            <table class="table table-sm category-table">
                                <thead>
                                    <tr>
                                        <th>Reward</th>
                                        <th>Quantity</th>
                                        <th>Tier</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($rewardsNow as $reward)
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
                                        </tr>
                                    @endforeach
                            </table>
                            <a class="btn btn-primary" href="{{ url('admin/supporter/rewards/edit/' . Carbon\Carbon::now()->month) }}">Edit {{ Carbon\Carbon::now()->format('F') }}'s rewards</a>
                        </div>
                    </div>
                @endif
                <hr>
                <h5>All rewards:</h5>
                @if (!count($rewards))
                    <p>No rewards found.</p>
                @else
                    <div class="row px-2">
                        @foreach ($rewards as $key => $group)
                            <div class="card m-1 col-md-4">
                                <div class="card-body text-center">
                                    <h5>{{ $key != 'all' ? Carbon\Carbon::create()->month($key)->format('F') : 'Repeated' }} Rewards</h5>
                                    <table class="table table-sm category-table">
                                        <thead>
                                            <tr>
                                                <th>Reward</th>
                                                <th>Quantity</th>
                                                <th>Tier</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($group as $reward)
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
                                                </tr>
                                            @endforeach
                                    </table>
                                    <a class="btn btn-primary float-right" href="{{ url('admin/supporter/rewards/edit/' . $key) }}">
                                        Edit
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="card">
        <h1 class="card-header">Site Specific Rewards</h1>

        <div class="card-body">
            <a data-toggle="collapse" href="#kofi-shop" role="button" aria-expanded="false" aria-controls="kofi-shop">
                <h3>Ko-Fi Shop Orders <i class="fas fa-caret-down"></i></h3>
            </a>
            <div class="collapse" id="kofi-shop">
                <p>Here you can link Ko-Fi shop items to on-site rewards that will distribute automatically.</p>
                <p>Please pay careful attention to how shop items should be set up.</p>

                <div class="text-right mb-3">
                    <a class="btn btn-primary" href="{{ url('admin/supporter/rewards/ko-fi/shop-order/create') }}"><i class="fas fa-plus"></i> Create Shop Order</a>
                </div>

                <h4>Current Shop Orders:</h4>
                @if (!count($shopOrders))
                    <p>No shop orders found.</p>
                @else
                    <table class="table table-sm category-table">
                        <thead>
                            <tr>
                                <th>Link</th>
                                <th>Rewards</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($shopOrders as $link => $rewards)
                                <tr>
                                    <td>
                                        <a href="https://ko-fi.com/s/{{ $link }}" target="_blank" data-toggle="tooltip" data-placement="top" title="Unfortunately, the Ko-Fi API does not allow us to get the name of the item.">
                                            {{ $link }}
                                        </a>
                                    </td>
                                    <td>
                                        @foreach ($rewards as $reward)
                                            {!! $reward->reward->displayName !!} x {{ $reward->quantity }}{{ $loop->last ? '' : ', ' }}
                                        @endforeach
                                    </td>
                                    <td>
                                        <a class="btn btn-primary float-right" href="{{ url('admin/supporter/rewards/ko-fi/shop-order/edit/' . $reward->id) }}">
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            <hr />

            <a data-toggle="collapse" href="#kofi-donos" role="button" aria-expanded="false" aria-controls="kofi-donos">
                <h3>Ko-Fi Donation Rewards <i class="fas fa-caret-down"></i></h3>
            </a>
            <div class="collapse" id="kofi-donos">
                <p>To be implemented.</p>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    @parent
@endsection

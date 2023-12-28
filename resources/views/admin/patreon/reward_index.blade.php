@extends('admin.layout')

@section('admin-title')
    Rewards
@endsection

@section('admin-content')
    {!! breadcrumbs(['Admin Panel' => 'admin', 'Rewards' => 'admin/patreon/rewards']) !!}

    <h1>Rewards</h1>

    <h3>Supporter Rank</h3>
    <p>
        Supporter rank is given to all users who have pledged to the Patreon, as long as their current rank does not outrank it.
        <br />If their rank does outrank it, they will keep their current rank, however the supporter icon will be displayed next to their name.
        <br />This rank is given to all users who have pledged, regardless of the amount pledged.
        <br />Currently, supporter ranks {{ config('lorekeeper.supporters.supporter_rank_reset') ? 'are' : 'are not' }} reset if a user stops pledging.
        <br /><h5><b>Current Supporter Rank:</b> {!! $rank ? $rank->displayName : 'None' !!}</h5>
    </p>

    <hr />

    <h4>Current month: {{ Carbon\Carbon::now()->format('F') }}</h4>
    <p>You can edit rewards by what month they are in.</p>

    <div class="text-right mb-3">
        <a class="btn btn-primary" href="{{ url('admin/patreon/rewards/create') }}"><i class="fas fa-plus"></i> Create New Rewards</a>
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
                                        {{ config('lorekeeper.settings.currency_symbol') }}{{$reward->tier}} Tier
                                    @else
                                        All Tiers
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                </table>
                <a class="btn btn-primary" href="{{ url('admin/patreon/rewards/edit/' . Carbon\Carbon::now()->month) }}">Edit {{ Carbon\Carbon::now()->format('F') }}'s rewards</a>
            </div>
        </div>
    @endif
    <hr>
    <h5>All rewards:</h5>
    @if (!count($rewards))
        <p>No rewards found.</p>
    @else
        <div class="row">
            @foreach ($rewards as $key => $group)
                <div class="card m-1 col-md-4">
                    <div class="card-body text-center">
                        <h5>{{ Carbon\Carbon::create()->month($key)->format('F') }} Rewards</h5>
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
                        <a class="btn btn-primary float-right" href="{{ url('admin/patreon/rewards/edit/' . $key) }}">
                            Edit
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection

@section('scripts')
    @parent
@endsection

@extends('layouts.app')

@section('title')
    Users
@endsection

@section('content')
    {!! breadcrumbs(['Users' => 'users']) !!}
    <h1>
        <img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        User Index
        @if ($blacklistLink)
            <a href="{{ url('blacklist') }}" class="btn btn-dark float-right ml-2">Blacklist</a>
        @endif
        @if ($deactivatedLink || (Auth::check() && Auth::user()->isStaff))
            <a href="{{ url('deactivated-list') }}" class="btn btn-dark float-right">Deactivated Accounts</a>
        @endif
    </h1>

    <div>
        {!! Form::open(['method' => 'GET', 'class' => '']) !!}
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="mb-2"><i class="fas fa-search text-green mr-2"></i>Quick Search</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        Username:
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            {!! Form::text('name', Request::get('name'), ['class' => 'form-control', 'placeholder' => 'Name']) !!}
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        Rank:
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-list"></i></span>
                            </div>
                            {!! Form::select('rank_id', $ranks, Request::get('rank_id'), ['class' => 'form-control']) !!}
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div class="form-inline mb-2 mb-md-0">
                        <span style="padding-right:8px;"> Sort: </span>
                        {!! Form::select(
                            'sort',
                            [
                                'alpha' => 'Sort Alphabetically (A-Z)',
                                'alpha-reverse' => 'Sort Alphabetically (Z-A)',
                                'alias' => 'Sort by Alias (A-Z)',
                                'alias-reverse' => 'Sort by Alias (Z-A)',
                                'rank' => 'Sort by Rank (Default)',
                                'newest' => 'Newest First',
                                'oldest' => 'Oldest First',
                            ],
                            Request::get('sort') ?: 'category',
                            ['class' => 'form-control'],
                        ) !!}
                    </div>
                    {!! Form::submit('Search', ['class' => 'btn btn-primary']) !!}
                </div>
                {!! Form::close() !!}
            </div>
        </div>
    </div>
    @include('widgets._online_count')
    {!! $users->render() !!}
    <div class="mb-4 logs-table">
        <div class="logs-table-header">
            <div class="row">
                <div class="col-12 col-md-4">
                    <div class="logs-table-cell">Username</div>
                </div>
                <div class="col-4 col-md-2">
                    <div class="logs-table-cell">Primary Alias</div>
                </div>
                <div class="col-4 col-md-2">
                    <div class="logs-table-cell">Rank</div>
                </div>
                <div class="col-4 col-md-2">
                    <div class="logs-table-cell">Joined</div>
                </div>
                <div class="col-4 col-md-2">
                    <div class="logs-table-cell">Last seen</div>
                </div>
            </div>
        </div>
        <div class="logs-table-body">
            @foreach ($users as $user)
                <div class="logs-table-row">
                    <div class="row flex-wrap">
                        <div class="col-12 col-md-4">
                            <div class="logs-table-cell">{!! $user->displayName !!}・{!! $user->isOnline() !!}</div>
                        </div>
                        <div class="col-4 col-md-2">
                            <div class="logs-table-cell">{!! $user->displayAlias !!}</div>
                        </div>
                        <div class="col-4 col-md-2">
                            <div class="logs-table-cell">{!! $user->rank->displayName !!}</div>
                        </div>
                        <div class="col-4 col-md-2">
                            <div class="logs-table-cell">{!! pretty_date($user->created_at, false) !!}</div>
                        </div>
                        <div class="col-4 col-md-2">
                            <div class="logs-table-cell">{{ isset($user->last_seen) ? Carbon\Carbon::parse($user->last_seen)->diffForHumans() : '-' }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    {!! $users->render() !!}

    <div class="text-center mt-4 small text-muted">{{ $users->total() }} result{{ $users->total() == 1 ? '' : 's' }} found.</div>
@endsection

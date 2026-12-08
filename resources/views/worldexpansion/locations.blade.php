@extends('worldexpansion.layout')

@section('title')
    Locations
@endsection

@section('content')
    {!! breadcrumbs(['World' => 'world', 'Locations' => 'world/locations']) !!}
    <h1><img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        Locations</h1>
    <div>
        {!! Form::open(['method' => 'GET', 'class' => '']) !!}
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="mb-2"><i class="fas fa-search text-green mr-2"></i>Quick Search</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        Location name:
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            {!! Form::text('name', Request::get('name'), ['class' => 'form-control', 'placeholder' => 'Name']) !!}
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        Location Type:
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-list"></i></span>
                            </div>
                            {!! Form::select('type_id', $types, Request::get('name'), ['class' => 'form-control']) !!}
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
                                'type' => 'Sort by Type',
                                'newest' => 'Newest First',
                                'oldest' => 'Oldest First',
                            ],
                            Request::get('sort') ?: 'type',
                            ['class' => 'form-control'],
                        ) !!}
                    </div>
                    {!! Form::submit('Search', ['class' => 'btn btn-primary']) !!}
                </div>
                {!! Form::close() !!}
            </div>
        </div>
    </div>

    {!! $locations->render() !!}
    <div class="row mx-0">
        @foreach ($locations as $location)
            <div class="col-12 col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-header">
                        <div class="world-entry-image">
                            @isset($location->thumb_extension)
                                <a href="{{ $location->thumbUrl }}" data-lightbox="entry" data-title="{{ $location->name }}"><img src="{{ $location->thumbUrl }}" class="world-entry-image mb-3 mw-100" /></a>
                            @endisset
                        </div>
                        <h3 class="mb-0 text-center">{!! $location->fullDisplayName !!}</h3>
                        <p class="mb-0 text-center">{!! $location->category ? $location->category->displayName : '' !!}</p>

                        <p class="text-center mb-0"><strong>
                                {!! $location->type ? ucfirst($location->type->displayName) : '' !!} {!! $location->parent ? 'inside ' . $location->parent->displayName : '' !!}
                            </strong></p>
                    </div>
                    <div class="card-body py-0">
                        @if (($user_enabled && $location->is_user_home) || ($ch_enabled && $location->is_character_home))
                            <div class="pt-3">
                                <p class="text-center mb-0"><strong>
                                        Can be home to
                                        {!! $location->is_character_home && $location->is_user_home ? 'both' : '' !!}
                                        {!! $user_enabled && $location->is_user_home ? 'users' : '' !!}{!! $location->is_character_home && $location->is_user_home ? ' and' : '' !!}{!! !$location->is_character_home && $location->is_user_home ? '.' : '' !!}
                                        {!! $ch_enabled && $location->is_character_home ? 'characters.' : '' !!}
                                    </strong></p>
                            </div>
                        @endif

                        @if (count($location->children))
                            <div class="pt-3">
                                <strong class="mt-3 mb-0">Contains the following:</strong>
                                @foreach ($location->children->groupBy('type_id') as $group => $children)
                                    <p class="mb-0">
                                        <strong>
                                            @if (count($children) == 1)
                                                {{ $loctypes->find($group)->name }}@else{{ $loctypes->find($group)->names }}
                                            @endif:
                                        </strong>

                                        @foreach ($children as $key => $child)
                                            {!! $child->fullDisplayName !!}@if ($key != count($children) - 1)
                                                ,
                                            @endif
                                        @endforeach
                                @endforeach
                                </p>
                            </div>
                        @endif
                    </div>

                    @isset($location->summary)
                        <div class="card-body pt-3">
                            <p class="mb-0"> {!! $location->summary !!}</p>
                        </div>
                    @endisset

                    @if (count(allAttachments($location)))
                        <div class="card-footer mt-auto">
                            @foreach (allAttachments($location) as $type => $attachments)
                                <p class="text-center mb-0">Associated with {{ count($attachments) }} {{ strtolower($type) }}{{ count($attachments) == 1 ? '' : 's' }}.</p>
                            @endforeach
                        </div>
                    @endif

                </div>
            </div>
        @endforeach
    </div>
    {!! $locations->render() !!}

    <div class="text-center mt-4 small text-muted">{{ $locations->total() }} result{{ $locations->total() == 1 ? '' : 's' }} found.</div>
@endsection

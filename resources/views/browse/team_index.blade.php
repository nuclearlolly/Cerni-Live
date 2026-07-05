@extends('layouts.app')

@section('title')
    Team
@endsection

@section('content')
    {!! breadcrumbs(['Team' => 'team']) !!}

    <h1><img class="img-fluid" style="max-width:40px;" src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA"> {{ config('lorekeeper.settings.site_name') }} Team</h1>
        <div class="card-body mb-2">
            <div class="alert alert-info mb-0">
                <em class="fas fa-info-circle"></em>
                Get to know our team a little better! Make sure to check how each staff would prefer to be addressed and contacted if needed.
            </div>
        </div>
    @foreach ($staff as $rankId => $staffRanks)
        <h3 class="my-3 text-center" style="color: #{{ $ranks[$rankId]->color }}">
            <i class="{{ $ranks[$rankId]->icon }}"></i> {{ $ranks[$rankId]->name }}
        </h3>
        <p class="text-center">{!! $ranks[$rankId]->parsed_description !!}</p>

        @foreach ($staffRanks->chunk(4) as $chunk)
            <div class="row justify-content-center">
                @foreach ($chunk as $user)
                    <div class="col-12 col-md-6 mb-3">
                        @include('browse._staff_listing_content')
                    </div>
                @endforeach
            </div>
        @endforeach
        <hr>
    @endforeach
@endsection

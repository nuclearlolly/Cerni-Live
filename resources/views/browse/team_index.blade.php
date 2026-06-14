@extends('layouts.app')

@section('title')
    Team
@endsection

@section('content')
    {!! breadcrumbs(['Team' => 'team']) !!}

    <h1>{{ config('lorekeeper.settings.site_name') }} Team</h1>
    <div class="card">
        <div class="card-body" style="padding-bottom:0.50rem">
    <p class="text-center">Get to know our team a little better! Make sure to check how each staff would prefer to be addressed and contacted if needed.</p>
</div>
</div>
    <hr>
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

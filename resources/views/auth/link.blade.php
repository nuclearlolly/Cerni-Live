@extends('layouts.app')

@section('title')
    Link Account
@endsection

@section('content')
    <h1><img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        Link Account</h1>
    <p>Your account does not have any external social media accounts linked to it. For the purposes of verifying your identity, you must link at least one of the following accounts to your {{ config('lorekeeper.settings.site_name', 'Lorekeeper') }}
        account. This will give you access to more personalised features of this site.</p>

    <div class="alert alert-warning">You can add other accounts after this process has been completed. Please make sure you are logged into the correct account before continuing.</div>

    <div class="mx-auto" style="width: 250px;">
        @foreach (config('lorekeeper.sites') as $provider => $site)
            @if (isset($site['auth']) && $site['auth'] && isset($site['primary_alias']) && $site['primary_alias'])
                <div class="d-flex mb-3">
                    <div class="d-flex justify-content-end align-items-center"><i class="{{ $site['icon'] }} fa-fw mr-3"></i></div>
                    <div class=""><a href="{{ url('auth/redirect/' . $provider) }}" class="btn btn-outline-primary">Link <strong>{{ $site['full_name'] }}</strong> Account</a></div>
                </div>
            @endif
        @endforeach
    </div>
@endsection

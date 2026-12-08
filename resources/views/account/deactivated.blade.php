@extends('layouts.app')

@section('title')
    Deactivated
@endsection

@section('content')
    {!! breadcrumbs(['Deactivated' => 'banned']) !!}

    <h1><img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        Deactivated</h1>

    <p>Your account has been deactivated as of {!! format_date(Auth::user()->settings->deactivated_at) !!}. {{ Auth::user()->settings->deactivate_reason ? 'The following reason was given:' : '' }}</p>

    @if (Auth::user()->settings->deactivate_reason)
        <div class="alert alert-danger">
            <div class="alert-header">{!! Auth::user()->deactivater->displayName !!}:</div>
            {!! nl2br(htmlentities(Auth::user()->settings->deactivate_reason)) !!}
        </div>
    @endif

    <p>As such, you may not continue to to use site features. Items, currencies, characters and any other assets attached to your account cannot be transferred to another user, nor can another user transfer any assets to your account. Any pending
        submissions have also been removed from the submission queue. </p>

    @if (Auth::user()->is_deactivated)
        <div class="text-right">
            <a href="#" class="btn btn-outline-danger reactivate-button">Reactivate Account</a>
        </div>
    @endif
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $('.reactivate-button').on('click', function(e) {
                e.preventDefault();
                loadModal("{{ url('reactivate') }}", 'Reactivate Account');
            });
        });
    </script>
@endsection

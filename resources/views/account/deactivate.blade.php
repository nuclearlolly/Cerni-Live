@extends('account.layout')

@section('account-title')
    Settings
@endsection

@section('account-content')
    {!! breadcrumbs(['My Account' => Auth::user()->url, 'Deactivate Account' => 'account/deactivate']) !!}

    <h1><img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        Deactivate Account</h1>

    <p>
        If you wish to deactivate your account for whatever reason, you may do so here. This does not delete your account in totality, but it hides your information
        from the public. Due to the way our website is set up, this is the closest we can get to account deletion. You will be able to reactivate your account at any time.
    </p>
    <p>
        This will automatically cancel all pending design updates, submissions, and trades associated with your account.
    </p>

    <div class="card p-3 mb-2">
        <h3>Deactivate your account</h3>
        {!! Form::open(['url' => 'account/deactivate', 'id' => 'deactivateForm']) !!}
        <div class="form-group">
            {!! Form::label('Reason (Optional; no HTML)') !!}
            {!! Form::textarea('deactivate_reason', Auth::user()->settings->deactivate_reason, ['class' => 'form-control']) !!}
        </div>
        <div class="text-right">
            {!! Form::submit(Auth::user()->is_deactivated ? 'Edit' : 'Deactivate', ['class' => 'btn btn' . (Auth::user()->is_deactivated ? '' : '-outline') . '-danger deactivate-button']) !!}
        </div>
        {!! Form::close() !!}
    </div>
@endsection

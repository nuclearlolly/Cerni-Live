@extends('layouts.app')

@section('title')
    Forgot Password
@endsection

@section('content')
    @if (isset($status) || (isset($errors) && count($errors)))
        <div class="alert alert-success mb-4">
            Form submitted successfully. If this email address is registered to an account, you will receive a password reset email.
        </div>
    @endif

    <h1><img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        Forgot Password</h1>

    <p>Please enter the email address associated with your account. An email will be sent to this address to reset your password.</p>

    {!! Form::open(['url' => 'forgot-password']) !!}
    <div class="form-group row">
        {!! Form::label('Email', null, ['class' => 'col-md-3 col-form-label text-md-right']) !!}
        <div class="col-md-7">
            {!! Form::text('email', null, ['class' => 'form-control']) !!}
        </div>
    </div>
    <div class="text-right">
        {!! Form::submit('Submit', ['class' => 'btn btn-primary']) !!}
    </div>
    {!! Form::close() !!}
@endsection

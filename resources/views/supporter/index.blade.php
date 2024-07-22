@extends('home.layout')

@section('home-title')
    Supporter Page
@endsection

@section('home-content')
    {!! breadcrumbs(['Supporter' => 'supporter']) !!}

    <h1>Supporter Page</h1>
    <p>
        Here you can find your supporter information and claim supporter rewards.
    </p>

    @if (config('lorekeeper.supporters.patreon.enabled') && config('lorekeeper.supporters.kofi.enabled'))
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            Unlike Ko-Fi rewards, Patreon rewards are not automatically applied to your account and must be claimed manually after your pledge has been processed.
        </div>
    @endif

    <div class="row">
        @if (config('lorekeeper.supporters.patreon.enabled'))
            <div class="col-md-{{ config('lorekeeper.supporters.kofi.enabled') ? '6' : '12' }}">
                <div class="card">
                    <div class="card-header h2"><i class="fab fa-patreon"></i> Patreon</div>
                    <div class="card-body">
                        <a class="btn btn-block btn-primary mb-3" href="{{ url('supporter/patreon') }}">
                            <i class="fab fa-patreon mr-2"></i>
                            View Patreon Information
                        </a>
                        {!! config('lorekeeper.supporters.patreon.widget') !!}
                    </div>
                </div>
            </div>
        @endif
        @if (config('lorekeeper.supporters.kofi.enabled'))
            <div class="col-md-{{ config('lorekeeper.supporters.patreon.enabled') ? '6' : '12' }}">
                <div class="card">
                    <div class="card-header h2"><i class="fas fa-coffee"></i> Ko-Fi</div>
                    <div class="card-body">
                        <a class="btn btn-block btn-primary mb-3" href="{{ url('supporter/ko-fi') }}">
                            <i class="fas fa-coffee mr-2"></i>
                            View Ko-Fi Information
                        </a>
                        {!! config('lorekeeper.supporters.kofi.widget') !!}
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

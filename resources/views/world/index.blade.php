@extends('world.layout')

@section('world-title')
    Home
@endsection

@section('content')
    {!! breadcrumbs(['Encyclopedia' => 'world']) !!}

    <h1>Encyclopedia</h1>
    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-body text-center">
                    <img class="img-fluid" src="{{ asset('images/account.png') }}" alt="Account" style="max-width:255px;" />
                    <h5 class="card-title">Support us</h5>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><a href="{{ url('info/Anatomy') }}">Kofi</a></li>
                    <li class="list-group-item"><a href="{{ url('info/Anatomy') }}">Official Customs</a></li>
                    <li class="list-group-item"><a href="{{ url('info/Anatomy') }}">Discord Server</a></li>
                    <li class="list-group-item"><a href="{{ url('info/Anatomy') }}">Toyhouse World</a></li>
                    <li class="list-group-item"><a href="{{ url('info/Anatomy') }}">Deviantart</a></li>
                </ul>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-body text-center">
                    <img class="img-fluid" src="{{ asset('images/characters.png') }}" alt="Characters" style="max-width:255px;" />
                    <h5 class="card-title">Species Guide</h5>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><a href="{{ url('info/Anatomy') }}">Anatomy</a></li>
                    <li class="list-group-item"><a href="{{ url('world/species/1/traits') }}">Traits</a></li>
                    <li class="list-group-item"><a href="{{ url('characters/transfers/incoming') }}">Explore</a></li>
                    <li class="list-group-item"><a href="{{ url('world/' . __('volumes.library')) }}">Archives</a></li>
                    <li class="list-group-item"><a href="{{ url('info/World') }}">World</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-body text-center">
                    <img class="img-fluid" src="{{ asset('images/inventory.png') }}" alt="Inventory" style="max-width:255px;" />
                    <h5 class="card-title">Activities</h5>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><a href="{{ url('prompts/prompts') }}">Prompts</a></li>
                    <li class="list-group-item"><a href="{{ url('dailies') }}">Dailies</a></li>
                    <li class="list-group-item"><a href="{{ url('world/awards') }}">Awards</a></li>
                    <li class="list-group-item"><a href="{{ url('world/collections') }}">Collections</a></li>
                    <li class="list-group-item"><a href="{{ url('characters/pairings') }}">Breeding</a></li>
                    <li class="list-group-item"><a href="{{ url('characters/pairings') }}">Explore</a></li>
                </ul>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-body text-center">
                    <img class="img-fluid" src="{{ asset('images/currency.png') }}" alt="Bank" style="max-width:255px;" />
                    <h5 class="card-title">Masterlists</h5>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><a href="{{ url('users') }}">Users</a></li>
                    <li class="list-group-item"><a href="{{ url('masterlist') }}">Cernis</a></li>
                    <li class="list-group-item"><a href="{{ url('sublist/NPC') }}">NPCs</a></li>
                    <li class="list-group-item"><a href="{{ url('world/pets') }}">Pets</a></li>
                </ul>
            </div>
        </div>
    </div>
@endsection

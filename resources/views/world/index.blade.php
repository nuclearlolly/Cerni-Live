@extends('world.layout')

@section('world-title')
    Home
@endsection

@section('content')
    {!! breadcrumbs(['Encyclopedia' => 'world']) !!}

    <h1><img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        Encyclopedia</h1>
    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-body text-center">
                    <img class="img-fluid" src="{{ asset('images/account.png') }}" alt="Account" style="max-width:255px;" />
                    <h5 class="card-title">Support us</h5>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><a href="https://ko-fi.com/cerni">Kofi</a></li>
                    <li class="list-group-item"><a href="https://lollycommissions.weebly.com/">Official Customs</a></li>
                    <li class="list-group-item"><a href="https://discord.gg/cs9eZaVVS4">Discord Server</a></li>
                    <li class="list-group-item"><a href="https://toyhou.se/~world/247045.cerni-arpg">Toyhouse World</a></li>
                    <li class="list-group-item"><a href="https://acggoods.com/store/lollys-goodies?tab=all-items&category=Cerni+Merch">Merch</a></li>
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
                    <li class="list-group-item"><a href="{{ url('world/' . __('volumes.library')) }}">Library</a></li>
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

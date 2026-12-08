@extends('world.layout')

@section('world-title')
    {{ $species->name }}
@endsection

@section('content')
    {!! breadcrumbs(['World' => 'world', 'Species' => 'world/species', $species->name => $species->url, 'Traits' => 'world/species/' . $species->id . 'traits']) !!}
    <h1><img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        {{ $species->name }} Base Traits</h1>
    <div class="row align-items-stretch">
        <div class="col-lg-9 pr-lg-2 d-flex">
            <div class="card mb-3 flex-grow-1">
                <div class="card-body">
                    <p>This is a visual index of all <strong>{!! $species->displayName !!} Base Traits</strong>. Click a trait to view more info on it!</p>
                    <p>Traits can be combined in many ways, as long as they do not become a trait of a higher rarity. Some specific combinations also allows for unique usages of certain traits (Example: Long Ears and Flatten Ears). If unsure, always
                        reach out for a member of our staff.</p>
                    <p><a class="display-rarity" style="color: #f56dafff;">Dominant Traits</a> are free and can be used as wished, <a class="display-rarity" style="color: #62cdf4ff;">Recessive Traits</a> however require a <strong>Trait Token</strong>, those
                        can be found in the <a href="{{ url('shops/4') }}">User Shop.</a> or through specific tasks such as Dailies, Prompts, etc.</p>
                    <div class="alert alert-info mb-0">
                        <div class="pr-2">
                            <em class="fas fa-info-circle"></em>
                            If unsure about how to incorporate specific traits into your design, feel free to contact a member of our staff! You can meet our staff at <strong><a href="{{ url('team') }}">Staff Team</a></strong>.
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 mb-3 pl-lg-2 d-flex">
            <div class="card h-100 w-100 d-flex flex-column">
                <div class="card-body d-flex flex-column">
                    <div class="text-center">
                        <img class="img-fluid img-move" style="max-width:150px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/122858661_8vrRCnKFh8hqUkC.png">
                    </div>
                    <div class="mt-auto text-center pt-3">
                        <a href="{{ url('world/traits') }}" class="btn btn-outline-info">
                            View all Traits
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('world._features_index', ['features' => $features, 'showSubtype' => true])
@endsection

@section('scripts')
    @if (config('lorekeeper.extensions.visual_trait_index.trait_modals'))
        @include('world._features_index_modal_js')
    @endif
@endsection

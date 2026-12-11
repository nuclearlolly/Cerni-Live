@extends('world.layout')

@section('world-title')
    Universal Trait Index
@endsection

@section('content')
    {!! breadcrumbs(['World' => 'world', 'Universal Trait Index' => 'world/universaltraits']) !!}
    <h1><img class="img-fluid" style="max-width:40px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716169_vhqVbYs0ZYhd3Fk.webp"> Universal Trait Index</h1>

    <p>This is a visual index of all universal traits. Click a trait to view more info on it!</p>

    @include('world._features_index', ['features' => $features, 'showSubtype' => false])
@endsection

@section('scripts')
    @if (config('lorekeeper.extensions.visual_trait_index.trait_modals'))
        @include('world._features_index_modal_js')
    @endif
@endsection

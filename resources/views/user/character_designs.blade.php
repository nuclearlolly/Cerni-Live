@extends('user.layout')

@section('profile-title')
    @if ($isDesign)
        {{ $user->name }}'s Character Designs
    @else
        {{ $user->name }}'s Character Art
    @endif
@endsection

@section('profile-content')
    @if ($isDesign)
        {!! breadcrumbs(['Users' => 'users', $user->name => $user->url, 'Character Designs' => $user->url . '/designs']) !!}
    @else
        {!! breadcrumbs(['Users' => 'users', $user->name => $user->url, 'Character Art' => $user->url . '/art']) !!}
    @endif

    <h1>
        @if ($isDesign)
            <img class="img-fluid" style="max-width:40px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716169_vhqVbYs0ZYhd3Fk.webp"> {!! $user->displayName !!}'s Character Designs
        @else
            <img class="img-fluid" style="max-width:40px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716169_vhqVbYs0ZYhd3Fk.webp"> {!! $user->displayName !!}'s Character Art
        @endif
    </h1>

    @include('user._characters', ['characters' => $characters, 'myo' => false, 'owner' => false, 'userpage_exts' => false])
@endsection

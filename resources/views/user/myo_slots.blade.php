@extends('user.layout')

@section('profile-title')
    {{ $user->name }}'s MYO Slots
@endsection

@section('profile-content')
    {!! breadcrumbs(['Users' => 'users', $user->name => $user->url, 'MYO Slots' => $user->url . '/myos']) !!}

    <h1>
        <img class="img-fluid" style="max-width:40px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716169_vhqVbYs0ZYhd3Fk.webp"> {!! $user->displayName !!}'s MYO Slots
    </h1>

    @include('user._characters', ['characters' => $myos, 'myo' => true, 'owner' => true, 'userpage_exts' => true])
@endsection

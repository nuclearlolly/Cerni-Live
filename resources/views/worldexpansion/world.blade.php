@extends('worldexpansion.layout')

@section('title')
    {{ $world->title }}
@endsection

@section('content')
    {!! breadcrumbs(['World' => 'world', $world->title => 'world/info']) !!}

    <h1><img class="img-fluid" style="max-width:40px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716169_vhqVbYs0ZYhd3Fk.webp"> {{ $world->title }}</h1>

    <div class="site-page-content parsed-text">
        {!! $world->parsed_text !!}
    </div>
@endsection

@extends('layouts.app')

@section('title')
    Home
@endsection

@section('content')
    @if (Auth::check())
        @include('pages._dashboard')
    @else
        @include('pages._logged_out')
    @endif
@endsection

@section('sidebar')
    @include('pages._sidebar')
@endsection
@section('second-sidebar')
    @include('pages._secondsidebar')
@endsection

<style>
    .fab {
        display: inline-block;
        font-style: normal;
        font-variant: normal;
        text-rendering: auto;
        line-height: 1;
        font-family: "Font Awesome 5 Free";
        padding-right: 2px;
    }

    .fa-discord {
        background: #7289da00;
        color: color: #491577;
    }

    .fab :hover {
        color: #641da1;
    }
</style>

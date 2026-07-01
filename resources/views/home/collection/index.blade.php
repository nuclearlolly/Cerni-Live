@extends('home.layout')

@section('home-title')
    Collection
@endsection

@section('home-content')
    {!! breadcrumbs(['Collection' => 'collection']) !!}

    <h1>
        <img class="img-fluid" style="max-width:40px;" src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA"> Collection Gallery
    </h1>
    <p> This is a list of all collections, as well as your completed collections. </p>

    <div class="card">
        <div class="card-body">
    <h3>Incomplete Collections</h3>
    @if (Auth::user()->incompletedCollections->count())
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs">
                    @foreach ($incomplete as $categoryId => $categorycollections)
                        <li class="nav-item">
                            <a class="btn nav-link a {{ $loop->first ? 'active' : '' }}" id="categoryTab-{{ isset($categories[$categoryId]) ? $categoryId : 'misc' }}" data-toggle="tab"
                                href="#collectiontestincomp-{{ isset($categories[$categoryId]) ? $categoryId : 'misc' }}" role="tab">
                                {!! isset($categories[$categoryId]) ? $categories[$categoryId]->name : 'Miscellaneous' !!}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="card-body tab-content" style="margin-top:10px; padding-bottom: 0rem;">
                @foreach ($incomplete as $categoryId => $categorycollections)
                    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="collectiontestincomp-{{ isset($categories[$categoryId]) ? $categoryId : 'misc' }}">
                        @foreach ($categorycollections->chunk(4) as $incomplete)
                            <div class="row mb-3">
                                @foreach ($incomplete as $collection)
                                    @include('home.collection._smaller_collection_card', ['collection' => $collection])
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
    @else
        You've completed all current collections!
    @endif
    </div>
    </div>

    <div class="card" style="margin-top:10px;">
        <div class="card-body">
    <h3>Your Completed Collections</h3>
    @if (Auth::user()->collections->count())
                <ul class="nav nav-tabs card-header-tabs">
                    @foreach ($collections as $categoryId => $categorycollections)
                        <li class="nav-item">
                            <a class="btn nav-link a {{ $loop->first ? 'active' : '' }}" id="categoryTab-{{ isset($categories[$categoryId]) ? $categoryId : 'misc' }}" data-toggle="tab"
                                href="#collectiontest-{{ isset($categories[$categoryId]) ? $categoryId : 'misc' }}" role="tab">
                                {!! isset($categories[$categoryId]) ? $categories[$categoryId]->name : 'Miscellaneous' !!}
                            </a>
                        </li>
                    @endforeach
                </ul>
            <div class="card-body tab-content" style="margin-top:10px; padding-bottom: 0rem;">
                @foreach ($collections as $categoryId => $categorycollections)
                    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="collectiontest-{{ isset($categories[$categoryId]) ? $categoryId : 'misc' }}">
                        @foreach ($categorycollections->chunk(4) as $collection)
                            <div class="row mb-3">
                                @foreach ($collection as $collection)
                                    @include('home.collection._smaller_collection_card', ['collection' => $collection])
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
    @else
        You haven't completed any collections!
    @endif
    </div>
    </div>
    <div class="text-right mb-4">
        <a href="{{ url(Auth::user()->url . '/collection-logs') }}">View logs...</a>
    </div>
@endsection
<style>
    .card-header-tabs {
    background-color: rgba(162, 0, 255, 0.08) !important;
    border-top-left-radius: 1rem;
    border-top-right-radius: 1rem;
    border-bottom-left-radius: .5rem;
    border-bottom-right-radius: .5rem;
}

    .a {
    background-color: rgba(174, 106, 251, 0.36) !important;
    color: #ffffff !important;
    border-top-left-radius: 1rem !important;
    border-top-right-radius: 1rem !important;
    border-bottom-left-radius: 0rem !important;
    border-bottom-right-radius: 0rem !important;
}
</style>

@section('scripts')
    <script>
        $(document).ready(function() {
            $('.btn-craft').on('click', function(e) {
                e.preventDefault();
                var $parent = $(this).parent().parent().parent();
                loadModal("{{ url('collection/complete') }}/" + $parent.data('id'), $parent.data('name'));
            });
        });
    </script>
@endsection

@extends('user.layout')

@section('profile-title')
    {{ $user->name }}'s Collections
@endsection

@section('profile-content')
    {!! breadcrumbs(['Users' => 'users', $user->name => $user->url, 'Logs' => $user->url . '/collection-logs']) !!}

    <h1>
        <img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        {!! $user->displayName !!}'s Collections
    </h1>

    <h3 class="text-center">
        {!! $user->displayName !!}'s Completed Collections
    </h3>
    @if ($user->collections->count())
        <div class="card character-bio">
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs">
                    @foreach ($collections as $categoryId => $categoryCollections)
                        <li class="nav-item">
                            <a class="nav-link {{ $loop->first ? 'active' : '' }}" id="categoryTab-{{ isset($categories[$categoryId]) ? $categoryId : 'misc' }}" data-toggle="tab"
                                href="#inventorytest-{{ isset($categories[$categoryId]) ? $categoryId : 'misc' }}" role="tab">
                                {!! isset($categories[$categoryId]) ? $categories[$categoryId]->name : 'Miscellaneous' !!}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="card-body tab-content">
                @foreach ($collections as $categoryId => $categoryCollections)
                    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="inventorytest-{{ isset($categories[$categoryId]) ? $categoryId : 'misc' }}">
                        @foreach ($categoryCollections->chunk(4) as $chunk)
                            <div class="row mb-3">
                                @foreach ($chunk as $itemId => $stack)
                                    <div class="col-sm-3 col-6 text-center inventory-Collection" data-id="{{ $stack->first()->pivot->id }}" data-name="{{ $user->name }}'s {{ $stack->first()->name }}">
                                        <div class="mb-1">
                                            <a href="{{ $stack->first()->idUrl }}"><img src="{{ $stack->first()->imageUrl }}" alt="{{ $stack->first()->name }}" class="img-fluid" /></a>
                                        </div>
                                        <div>
                                            {!! $stack->first()->displayName !!}</a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach

                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="text-center">{!! $user->displayName !!} hasn't completed any collections.</div>
    @endif

    @if ($user->collections->count())
        <br><br>
        <h3 class="text-center">
            {!! $user->displayName !!}'s Collection Logs
        </h3>
        {!! $logs->render() !!}
        <div class="row ml-md-2 mb-4">
            <div class="d-flex row flex-wrap col-12 mt-1 pt-1 px-0 ubt-bottom">
                <div class="col-6 col-md-2 font-weight-bold">Sender</div>
                <div class="col-6 col-md-2 font-weight-bold">Recipient</div>
                <div class="col-6 col-md-2 font-weight-bold">Collection</div>
                <div class="col-6 col-md-4 font-weight-bold">Log</div>
                <div class="col-6 col-md-2 font-weight-bold">Date</div>
            </div>
            @foreach ($logs as $log)
                @include('user._collection_log_row', ['log' => $log, 'owner' => $user])
            @endforeach
        </div>
        {!! $logs->render() !!}
    @endif
@endsection

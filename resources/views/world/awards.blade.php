@extends('world.layout')

@section('title')
    Awards
@endsection

@section('content')
    {!! breadcrumbs(['World' => 'world', 'Awards' => 'world/awards']) !!}
    <h1><img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        Awards</h1>
    <div>
        {!! Form::open(['method' => 'GET', 'class' => '']) !!}
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="mb-3"><i class="fas fa-search text-green mr-2"></i>Quick Search</h5>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        Award Name:
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-award"></i></span>
                            </div>
                            {!! Form::text('name', Request::get('name'), ['class' => 'form-control', 'placeholder' => 'Name']) !!}
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        Category:
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-list"></i></span>
                            </div>
                            {!! Form::select('award_category_id', $categories, Request::get('name'), ['class' => 'form-control']) !!}
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        Rarity:
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-gem"></i></span>
                            </div>
                            {!! Form::select('rarity_id', $rarities, Request::get('rarity_id') ?: 'none', ['class' => 'form-control']) !!}
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        Attachment
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-paperclip"></i></span>
                            </div>
                            {!! Form::select(
                                'ownership',
                                [
                                    'default' => 'Any Attachment',
                                    'all' => 'Attaches to All',
                                    'character' => 'Only Attaches to Characters',
                                    'user' => 'Only Attaches to Users',
                                ],
                                Request::get('ownership') ?: 'default',
                                ['class' => 'form-control'],
                            ) !!}
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div class="form-inline mb-2 mb-md-0">
                        <span style="padding-right:8px;"> Sort: </span>
                        {!! Form::select(
                            'sort',
                            [
                                'alpha' => 'Sort Alphabetically (A-Z)',
                                'alpha-reverse' => 'Sort Alphabetically (Z-A)',
                                'category' => 'Sort by Category',
                                'newest' => 'Newest First',
                                'oldest' => 'Oldest First',
                            ],
                            Request::get('sort') ?: 'alpha',
                            ['class' => 'form-control'],
                        ) !!}
                    </div>
                    {!! Form::submit('Search', ['class' => 'btn btn-primary']) !!}
                </div>
                {!! Form::close() !!}
            </div>
        </div>
        {!! $awards->render() !!}
        <div class="row">
            @foreach ($awards as $award)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        @if ($award->has_image)
                            <div class="card-header text-center" style="padding-bottom:0px;">
                                <a href="{{ $award->idUrl }}">
                                    <img src="{{ $award->imageUrl }}" class="img-fluid img-move">
                                </a>
                            </div>
                        @endif
                        <div class="card-body text-center" style="padding-top:0px;">
                            <h5 class="mt-3">{!! $award->displayName !!}</h5>
                            @if (isset($award->rarity) && $award->rarity)
                                <div class="mt-2 badge pl-3 pr-3 d-table mx-auto" style="border-radius:2em; {{ $award->rarity->color ? 'background-color: hsla(from #' . $award->rarity->color . ' h s l / 0.2);' : '' }}">
                                    <span class="rarity-name">{!! $award->rarity->displayName !!}</span>
                                </div>
                            @endif
                            <div>
                                @if ($award->is_character_owned)
                                    <i class="fas fa-paw mx-2" data-toggle="tooltip" title="This award can be held by characters."></i>
                                @endif
                                @if ($award->is_user_owned)
                                    <i class="fas fa-user mx-2" data-toggle="tooltip" title="This award can be held by users."></i>
                                @endif
                            </div>
                            @if (isset($award->category) && $award->category)
                                <strong>Category:</strong> {!! $award->category->displayName !!}
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        {!! $awards->render() !!}

        <div class="text-center mt-4 small text-muted">{{ $awards->total() }} award{{ $awards->total() == 1 ? '' : 's' }} found.</div>
    </div>
@endsection

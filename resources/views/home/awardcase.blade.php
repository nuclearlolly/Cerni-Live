@extends('home.layout')

@section('home-title')
    Awardcase
@endsection

@section('home-content')
    {!! breadcrumbs(['Awardcase' => 'awardcase']) !!}

    <h1>
        <img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        Awardcase
    </h1>
    <p>These are the awards you've earned for participating on this site.</p>
    @foreach ($awards as $categoryId => $categoryAwards)
        <div class="card mb-3 awardcase-category">
            <h5 class="card-header awardcase-header">
                {!! isset($categories[$categoryId]) ? '<a href="' . $categories[$categoryId]->searchUrl . '">' . $categories[$categoryId]->name . '</a>' : 'Miscellaneous' !!}
            </h5>
            <div class="card-body awardcase-body">
                @foreach ($categoryAwards->chunk(4) as $chunk)
                    <div class="row mb-3">
                        @foreach ($chunk as $awardId => $stack)
                            <div class="col-sm-3 col-6 text-center awardcase-award" data-id="{{ $stack->first()->pivot->id }}" data-name="{{ $user->name }}'s {{ $stack->first()->name }}">
                                <div class="mb-1">
                                    <a href="#" class="awardcase-stack {{ $stack->first()->is_featured ? 'alert alert-success' : '' }}"><img src="{{ $stack->first()->imageUrl }}" alt="{{ $stack->first()->name }}" class="mw-100" /></a>
                                </div>
                                <div>
                                    <a href="#" class="awardcase-stack awardcase-stack-name">{{ $stack->first()->name }}
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
    <div class="text-right mb-4">
        <a href="{{ url(Auth::user()->url . '/award-logs') }}">View logs...</a>
    </div>

    <h3>
        In Progress Awards
    </h3>
    <div class="card mb-3 awardcase-category">
        <div class="card-body awardcase-body">
            @php
                // get all completed awards where the award has allow_reclaiming set to false
                $completedAwards = $user
                    ->awards()
                    ->where(function ($query) {
                        $query->where('allow_reclaim', 0);
                    })
                    ->pluck('award_id')
                    ->toArray();
                $inProgressAwards = \App\Models\Award\Award::whereNotIn('id', $completedAwards)->get();
                // get rid of any that do not have progressions
                $inProgressAwards = $inProgressAwards->filter(function ($award) {
                    return $award->progressions->count() > 0;
                });
            @endphp
            @if (!$inProgressAwards->count())
                <p class="text-success mb-0">You have completed all available awards. Yay!</p>
            @else
                @foreach ($inProgressAwards as $award)
                    <div class="card mb-2">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-9">
                                    <h5>{!! $award->displayName !!}</h5>
                                </div>
                                <div class="col-3 text-right">
                                    <h5>({{ $award->progressionProgress($user) }}/{{ count($award->progressions) }})</h5>
                                </div>
                            </div>
                        </div>
                        <div class="card-body row mb-3">
                            @if ($award->imageUrl)
                                <div class="col-md-3 world-entry-image border-right">
                                    <a href="{{ $award->imageUrl }}" data-lightbox="entry" data-title="{{ $award->name }}"><img src="{{ $award->imageUrl }}" class="world-entry-image img-fluid" /></a>
                                </div>
                            @endif
                            <div class="{{ $award->imageUrl ? 'col-md-9' : 'col-md-12' }}">
                                @foreach ($award->progressions->chunk(4) as $chunk)
                                    <div class="row mb-3">
                                        @foreach ($chunk as $progression)
                                            <div class="col-md-3 text-center">
                                                {!! $progression->unlocked(Auth::user()) !!}
                                                x {{ $progression->quantity }}
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach

                                <div class="text-right mb-0">
                                    @if ($award->progressionProgress(Auth::user()) == count($award->progressions) && $award->canClaim(Auth::user()))
                                        <div class="mt-2">
                                            {!! Form::open(['url' => 'awardcase/claim/' . $award->id]) !!}
                                            {!! Form::submit('Claim Award', ['class' => 'btn btn-primary']) !!}
                                            {!! Form::close() !!}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

@endsection
@section('scripts')
    <script>
        $(document).ready(function() {
            $('.awardcase-stack').on('click', function(e) {
                e.preventDefault();
                var $parent = $(this).parent().parent();
                loadModal("{{ url('awardcase') }}/" + $parent.data('id'), $parent.data('name'));
            });
        });
    </script>
@endsection

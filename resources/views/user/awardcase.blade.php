@extends('user.layout')

@section('profile-title')
    {{ $user->name }}'s Awardcase
@endsection

@section('profile-content')
    {!! breadcrumbs(['Users' => 'users', $user->name => $user->url, 'Awardcase' => $user->url . '/awardcase']) !!}

    <h1>
        <img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        {!! $user->displayName !!}'s Awardcase
    </h1>
    @foreach ($awards as $categoryId => $categoryAwards)
        <div class="card mb-3 awardcase-category">
            <h5 class="card-header awardcase-header">
                {!! isset($categories[$categoryId]) ? '<a href="' . $categories[$categoryId]->searchUrl . '">' . $categories[$categoryId]->name . '</a>' : 'Miscellaneous' !!}
                <a class="small awardcase-collapse-toggle collapse-toggle " href="#{!! isset($categories[$categoryId]) ? str_replace(' ', '', $categories[$categoryId]->name) : 'miscellaneous' !!}" data-toggle="collapse">Show</a></h3>
            </h5>
            <div class="card-body awardcase-body collapse show" id="{!! isset($categories[$categoryId]) ? str_replace(' ', '', $categories[$categoryId]->name) : 'miscellaneous' !!}">
                @foreach ($categoryAwards->chunk(4) as $chunk)
                    <div class="row mb-3">
                        @foreach ($chunk as $awardId => $stack)
                            <div class="col-sm-3 col-6 text-center case-award" data-id="{{ $stack->first()->pivot->id }}" data-name="{{ $user->name }}'s {{ $stack->first()->name }}">
                                <div class="mb-1">
                                    <a href="#" class="awardcase-stack {{ $stack->first()->is_featured ? 'alert alert-success' : '' }}">
                                        <img src="{{ $stack->first()->imageUrl }}" class="img-fluid" alt="{{ $stack->first()->name }}" />
                                    </a>
                                </div>
                                <div>
                                    <a href="#" class="awardcase-stack awardcase-stack-name">{{ $stack->first()->name }}@if ($stack->first()->user_limit != 1)
                                            x{{ $stack->sum('pivot.count') }}
                                        @endif
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach


    <h3>Latest Activity</h3>
    <div class="row ml-md-2 mb-4">
        <div class="d-flex row flex-wrap col-12 mt-1 pt-1 px-0 ubt-bottom">
            <div class="col-6 col-md-2 font-weight-bold">Sender</div>
            <div class="col-6 col-md-2 font-weight-bold">Recipient</div>
            <div class="col-6 col-md-2 font-weight-bold">Award</div>
            <div class="col-6 col-md-4 font-weight-bold">Log</div>
            <div class="col-6 col-md-2 font-weight-bold">Date</div>
        </div>
        @foreach ($logs as $log)
            @include('user._award_log_row', ['log' => $log, 'owner' => $user])
        @endforeach
    </div>
    <div class="text-right">
        <a href="{{ url($user->url . '/award-logs') }}">View all...</a>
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

@if ($target->awards->where('is_featured', 1)->where('pivot.count', '>', 0)->count() && $count)
    <div class="my-3">
        <div class="row justify-content-center align-items-center">
            @foreach ($target->awards->where('is_featured', 1)->where('pivot.count', '>', 0)->unique()->take($count) as $award)
                <div class="text-center">
                        <div class="btn">
                          <a href="{{ $award->idUrl }}"><img src="{{ $award->imageUrl }}" alt="{{ $award->name }}" data-toggle="tooltip" data-title="{{ $award->name }}" /></a>
                        </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

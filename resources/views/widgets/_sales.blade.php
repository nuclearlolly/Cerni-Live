<div class="card text-center h-100">
    <div class="card-header justify-content-between align-items-center" style="padding-bottom:0px;">
        <h4><i class="fas fa-money-bill-wave"></i> Recent Sales</h4>
    </div>


    <div class="card-body" style="padding-top:0px;">
        @if ($saleses->count())
            @foreach ($saleses as $sales)
                <span class="text-center">
                    <h5 class="">{!! $sales->displayName !!}</h5>
                </span>
                <div class="row {{ !$loop->last ? '' : '' }} align-items-center">
                    @if ($sales->characters->count())
                        <div class="col-md-6 text-center" style="padding:0px; padding-left:8px;">
                            <div class="shine-thumb-container">
                                <a href="{{ $sales->url }}">
                                    <img src="{{ $sales->characters->random()->character->image->thumbnailUrl }}" alt="{!! $sales->characters->random()->character->fullName !!}" class="img-thumbnail" height="200" width="200" />
                                </a>
                            </div>
                            <span class="col-md-1 small text-center">
                                Posted {!! $sales->post_at ? pretty_date($sales->post_at) : pretty_date($sales->created_at) !!}{!! $sales->created_at != $sales->updated_at ? ' :: Last edited ' . pretty_date($sales->updated_at) : '' !!}
                            </span>
                        </div>
                    @endif

                    <div class="{{ $sales->characters->count() ? 'col-md-6' : 'col-12' }}">
                        @if ($sales->characters->count())
                            <div class="">
                                <b>{!! $sales->characters->first()->price !!} ({{ $sales->characters->first()->displayType }})</b>
                                <br>
                                <b>Artist:</b>
                                @foreach ($sales->characters->first()->character->image->artists as $artist)
                                    <span class="">{!! $artist->displayLink() !!}</span>
                                @endforeach
                                <br>
                            </div>
                        @else
                            <p class="pl-3 mb-0">{!! substr(strip_tags(str_replace('<br />', '&nbsp;', $sales->parsed_text)), 0, 300) !!}... <a href="{!! $sales->url !!}">View sale <i class="fas fa-arrow-right"></i></a></p>
                        @endif
                    </div>
                    <div class="card-body text-center">
                        @if ($sales->characters->count() == 1)
                            <a href="{{ $sales->url }}" class="btn btn-secondary text-center">View Character For {{ $sales->characters->first()->displayType }} <i class="fas fa-arrow-right"></i></a>
                        @else
                            <a href="{{ $sales->url }}" class="btn btn-secondary text-center">View {!! $sales->characters->count() !!} Characters For {{ $sales->characters->first()->displayType }} <i class="fas fa-arrow-right"></i></a>
                        @endif
                    </div>
                </div>
            @endforeach
        @else
            <div class="text-center pt-3">
                <h5 class="mb-0">There are no sales.</h5>
            </div>
        @endif
    </div>
</div>

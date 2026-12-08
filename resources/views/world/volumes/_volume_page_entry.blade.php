@if (Auth::check() && Auth::user()->hasPower('edit_data'))
    <div class="card-body" style="padding-bottom:40px;">
        <a data-toggle="tooltip" title="[ADMIN] Edit {{ __('volumes.volume') }}" href="{{ url('admin/data/volumes/edit/') . '/' . $volume->id }}" class="mb-2 float-right"><i class="fas fa-crown"></i></a>
    </div>
@endif
<div id="wrapper" style="padding-left:15px;padding-right:15px;">
    <div id="container">
        <section class="open-book" style="padding-bottom:10px;">
            <div class="card-body" style="padding:0px;">
                <div class="world-entry">
                    <div class="{{ $volume->imageUrl ? '' : '' }}">
                        <div class="card-body text-center" style="padding-top:0px;">
                            <h3 style="margin-bottom:0px;">{!! $volume->volumeName(Auth::user() ?? null, $isAdmin ?? false) !!}
                                @include('world.volumes._volume_icons', ['volume' => $volume])
                            </h3>
                            @if ($volume->book)
                                <div>
                                    <strong>In {{ __('volumes.book') }}: {!! $volume->book->displayName !!}</strong>
                                </div>
                            @endif
                        </div>
                        <article>
                            <div class="world-entry-text" style="padding-left:10px; padding-right:10px;">
                                {!! $volume->volumeDesc(Auth::user() ?? null, $isAdmin ?? false) !!}
                            </div>
                        </article>
                    </div>
                </div>
            </div>
            <div class="row">
                @if ($volume->prevNextVolume('previous'))
                    <div class="col md-1 text-left">
                        <div class="text-left img-fluid btn">
                            <a href="{{ $volume->prevNextVolume('previous')->idUrl }}"><img src="{{ $volume->book->nextImageUrl }}" alt="previous page" style="max-width: 70px;" /></a>
                        </div>
                    </div>
                @endif
                @if ($volume->prevNextVolume('next'))
                    <div class="col md-1 text-right">
                        <div class="text-right img-fluid btn">
                            <a href="{{ $volume->prevNextVolume('next')->idUrl }}"><img src="{{ $volume->book->nextImageUrl }}" alt="next page" style="max-width: 70px;" /></a>
                        </div>
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>

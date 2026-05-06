<div class="card mb-3">
    <div class="card-body">
        @if (Auth::check() && Auth::user()->hasPower('edit_data'))
            <a data-toggle="tooltip" title="[ADMIN] Edit {{ __('volumes.volume') }}" href="{{ url('admin/data/volumes/edit/') . '/' . $volume->id }}" class="mb-2 float-right"><i class="fas fa-crown"></i></a>
        @endif
        @if ($volume->isUnlocked(Auth::user() ?? null))
            <div class="card-body">
                @if ($volume->imageUrl)
                    <div class="justify-content-center text-center"><a href="{{ $volume->imageUrl }}" data-lightbox="entry" data-title="{{ $volume->name }}"><img src="{{ $volume->imageUrl }}" class="world-entry-image img-fluid"
                                alt="{{ $volume->name }}" /></a></div>
                @endif
                <div>
        @endif
        <div class="world-entry">
            <div class="{{ $volume->imageUrl ? '' : '' }}">
                <div class="card-body text-center">
                    <h3>{!! $volume->volumeName(Auth::user() ?? null, $isAdmin ?? false) !!}
                        @include('world.volumes._volume_icons', ['volume' => $volume])
                    </h3>
                    @if ($volume->book)
                        <div>
                            <strong>In {{ __('volumes.book') }}: {!! $volume->book->displayName !!}</strong>
                        </div>
                    @endif
                </div>
                <div class="world-entry-text">
                    {!! $volume->volumeDesc(Auth::user() ?? null, $isAdmin ?? false) !!}
                </div>
            </div>
            <div class="col text-center img-fluid btn">
                @if ($volume->prevNextVolume('previous'))
                    <a href="{{ $volume->prevNextVolume('previous')->idUrl }}"><img src="{{ $volume->book->nextImageUrl }}" alt="previous page" style="width: 100px;" /></a>
                @endif
            </div>
            <div class="col text-center img-fluid btn">
                @if ($volume->prevNextVolume('next'))
                    <a href="{{ $volume->prevNextVolume('next')->idUrl }}"><img src="{{ $volume->book->nextImageUrl }}" alt="next page" style="width: 100px;" /></a>
                @endif
            </div>
        </div>
    </div>
</div>
</div>

<div class="col-md-4">
    <div class="card character-bio" style="background-color: #a45625b2 !important; color: #3c1700 !important;">
        <div class="card-body tab-content">
            @if (Auth::check() && Auth::user()->hasPower('edit_data'))
                <a data-toggle="tooltip" title="[ADMIN] Edit {{ __('volumes.book') }}" href="{{ url('admin/data/volumes/books/edit/') . '/' . $book->id }}" class="mb-2 float-right"><i class="fas fa-crown"></i></a>
            @endif
            <div class="text-center">
                <h3 style="color: #3c1700 !important;">{!! $book->displayName !!}</h3>
                @if ($book->tags->count())
                    <li class="list-group-item" style="padding: 0px;">
                        <strong>Tags:</strong>
                        @foreach ($book->tags as $tag)
                            {!! $tag->displayName !!}{{ !$loop->last ? ',' : '' }}
                        @endforeach
                    </li>
                @endif
                @if ($book->imageUrl)
                    <img src="{{ $book->imageUrl }}" class="img-fluid img-move mb-2" />
                @endif
                @if ($book->summary)
                    <div class="world-entry-text" style="padding-bottom: 20px;">
                        <i>{!! $book->summary !!}</i>
                    </div>
                @endif
                @if ($book->authors->count())
                    <li class="list-group-item" style="padding: 0px;">
                        <strong>Authors:</strong>
                        @foreach ($book->authors as $author)
                            {!! $author->displayLink() !!}
                            @if ($author->credit_type)
                                ({{ $author->credit_type }})
                            @endif
                            {{ !$loop->last ? ',' : '' }}
                        @endforeach
                    </li>
                @endif
                @if ($book->volumes->count())
                    <button class="collapsible text-center" style="padding-bottom: 0px;">
                        <h5 style="color: #3c1700 !important;">Show {{ __('volumes.volumes') }} ▾</h5>
                    </button>
                    <div class="content" style="border-bottom-right-radius: 0em; border-bottom-left-radius: 0em; padding-left: 30px; padding-right: 30px; background-color: #5114a200;">
                        <ul style="padding: 0px;">
                            @foreach ($book->volumes as $volume)
                                <li>{!! $volume->volumeName(Auth::user() ?? null, $isAdmin ?? false) !!}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
            <div class="text-right">
                <a href="{{ url('world/' . __('volumes.library') . '/' . __('volumes.book') . '/' . $book->id) }}">View full
                    {{ __('volumes.book') }}...</a>
            </div>
        </div>
    </div>
</div>
<style>
    a {
        color: #3c1700;
    }

    a:hover {
        color: #652a06;
    }

    h3 a {
        color: #dc7739 !important;
    }

    h3 a:hover {
        color: #f39843 !important;
    }
</style>
<script>
    if (!window.bookCollapsibleInitialized) {
        window.bookCollapsibleInitialized = true;

        document.addEventListener('click', function(event) {
            const button = event.target.closest('.collapsible');

            if (!button) return;

            button.classList.toggle('active');

            const content = button.nextElementSibling;

            if (content.style.maxHeight) {
                content.style.maxHeight = null;
            } else {
                content.style.maxHeight = content.scrollHeight + 'px';
            }
        });
    }
</script>

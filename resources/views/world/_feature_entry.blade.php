<div class="row world-entry">
        @if ($feature->has_image)
        <div class="col-md-3">
            <div class="world-entry-image">
                <a href="{{ $feature->imageUrl }}" data-lightbox="entry" data-title="{{ $feature->name }}">
                    <img src="{{ $feature->imageUrl }}" class="world-entry-image" alt="{{ $feature->name }}" />
                </a>
            </div>

            @if (isset($feature->rarity) && $feature->rarity)
                <div class="mt-2 text-center">
                    <div class="badge pl-3 pr-3" style="border-radius:2em; {{ $feature->rarity->color ? 'background-color: hsla(from #' . $feature->rarity->color . ' h s l / 0.2);' : '' }}">
                        <p class="mb-1 mt-1">
                            <span class="rarity-name">{!! $feature->rarity->displayName !!}</span>
                        </p>
                    </div>
                </div>
            @endif

            @if ($feature->exampleImages->count() == 1)
                <div class="text-center">
                    <hr>
                    <h5>Example</h5>
                    <a href="{{ $feature->singleExample->imageUrl }}" data-lightbox="entry" data-title="{{ $feature->name . ' example' }}">
                        <img src="{{ $feature->singleExample->imageUrl }}" class="world-entry-image" alt="{{ $feature->name . ' example' }}" style="max-height:10em;" />
                    </a>
                    @if ($feature->singleExample->summary)
                        <br>
                        {{ $feature->singleExample->summary }}
                    @endif
                </div>
            @elseif($feature->exampleImages->count() > 1)
                <div class="text-center">
                    <hr>
                    <h5>Examples</h5>
                    <div class="row justify-content-center">
                        <div id="example-carousel-{{ $feature->id }}" class="carousel slide" data-ride="carousel">
                            <ol class="carousel-indicators">
                                @foreach ($feature->exampleImages as $example)
                                    <li data-target="#example-carousel-{{ $feature->id }}" data-slide-to="{{ $loop->index }}" class="{{ $loop->first ? 'active' : '' }}"></li>
                                @endforeach
                            </ol>
                            <div class="carousel-inner">
                                @foreach ($feature->exampleImages as $example)
                                    <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                        <a href="{{ $example->imageUrl }}" data-lightbox="entry" data-title="{{ $feature->name . ' example' }}">
                                            <img class="d-block w-100" style="max-width: 14em;" src="{{ $example->imageUrl }}">
                                        </a>
                                        @if ($example->summary)
                                            {{ $example->summary }}
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <a class="carousel-control-prev" href="#example-carousel-{{ $feature->id }}" role="button" data-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="sr-only">Previous</span>
                            </a>
                            <a class="carousel-control-next" href="#example-carousel-{{ $feature->id }}" role="button" data-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="sr-only">Next</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    @endif
    <div class="{{ $feature->has_image ? 'col-md-9' : 'col-12' }}">
        <x-admin-edit title="Trait" :object="$feature" />
        @if (isset($isPage) && $isPage)
            <h1>
                @if (!$feature->is_visible)
                    <i class="fas fa-eye-slash mr-1"></i>
                @endif
                {!! $feature->displayName !!}
                <a href="{{ $feature->url }}" class="world-entry-search text-muted">
                    <i class="fas fa-book" data-toggle="tooltip" title="Search in Encyclopedia"></i>
                </a>
                <a href="{{ $feature->searchUrl }}" class="world-entry-search text-muted">
                    <i class="fas fa-search" data-toggle="tooltip" title="Search in Masterlist"></i>
                </a>
            </h1>
        @else
            <h3>
                @if (!$feature->is_visible)
                    <i class="fas fa-eye-slash mr-1"></i>
                @endif
                {!! $feature->displayName !!}
                <a href="{{ $feature->url }}" class="world-entry-search text-muted">
                    <i class="fas fa-book" data-toggle="tooltip" title="Search in Encyclopedia"></i>
                </a>
                <a href="{{ $feature->searchUrl }}" class="world-entry-search text-muted">
                    <i class="fas fa-search" data-toggle="tooltip" title="Search in Masterlist"></i>
                </a>
            </h3>
        @endif
        @if ($feature->feature_category_id)
            <div>
                <strong>Category:</strong> {!! $feature->category->displayName !!}
            </div>
        @endif
        @if ($feature->species_id)
            <div>
                <strong>Species:</strong> {!! $feature->species->displayName !!}
                @if (count($feature->getSubtypes(Auth::User() ?? null)))
                    ({!! $feature->displaySubtypes(Auth::User() ?? null) !!})
                @endif
            </div>
        @endif
        <div class="world-entry-text parsed-text">
            {!! $feature->parsed_description !!}
        </div>
    </div>
</div>

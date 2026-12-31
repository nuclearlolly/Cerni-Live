<div class="row world-entry">
    @if ($item->imageUrl)
        <div class="col-md-3">
            <div class="world-entry-image">
                <a href="{{ $item->imageUrl }}" data-lightbox="entry" data-title="{{ $item->name }}">
                    <img src="{{ $item->imageUrl }}" class="world-entry-image" alt="{{ $item->name }}" />
                </a>
            </div>

            @if (config('lorekeeper.extensions.item_entry_expansion.extra_fields'))
                @if (isset($item->rarity) && $item->rarity)
                    <div class="mt-2 text-center">
                        <div class="badge pl-3 pr-3" style="border-radius:2em; {{ $item->rarity->color ? 'background-color: hsla(from #' . $item->rarity->color . ' h s l / 0.2);' : '' }}">
                            <p class="mb-1 mt-1">
                                <span class="rarity-name">{!! $item->rarity->displayName !!}</span>
                            </p>
                        </div>
                    </div>
                @endif
            @endif
        </div>
    @endif
    <div class="{{ $item->imageUrl ? 'col-md-9' : 'col-12' }}">
        <x-admin-edit title="Item" :object="$item" />
        @if (isset($isPage) && $isPage)
            <h1>
                @if (!$item->is_released)
                    <i class="fas fa-eye-slash mr-1"></i>
                @endif
                {!! $item->displayName !!}
                <a href="{{ $item->url }}" class="world-entry-search text-muted">
                    <i class="fas fa-bookd " data-toggle="tooltip" title="Search in Encyclopedia"></i>
                </a>
            </h1>
        @else
            <h3>
                @if (!$item->is_released)
                    <i class="fas fa-eye-slash mr-1"></i>
                @endif
                {!! $item->displayName !!}
                <a href="{{ $item->url }}" class="world-entry-search text-muted">
                    <i class="fas fa-book" data-toggle="tooltip" title="Search in Encyclopedia"></i>
                </a>
            </h3>
        @endif
        <div class="row">
            @if (isset($item->category) && $item->category)
                <div class="col-md">
                    <p>
                        <strong>Category:</strong>
                        @if (!$item->category->is_visible)
                            <i class="fas fa-eye-slash mx-1 text-danger"></i>
                        @endif
                        <a href="{!! $item->category->url !!}">
                            {!! $item->category->name !!}
                        </a>
                    </p>
                </div>
            @endif
            @if (isset($item->subcategory) && $item->subcategory)
                <div class="col-md">
                    <p><strong>Subcategory:</strong> <a href="{{ $item->subcategory->searchUrl }}">{!! $item->subcategory->name !!}</a></p>
                </div>
            @endif
            @if (config('lorekeeper.extensions.item_entry_expansion.extra_fields'))
                @if (isset($item->itemArtist) && $item->itemArtist)
                    <div class="col-md">
                        <p><strong>Artist:</strong> {!! $item->itemArtist !!}</p>
                    </div>
                @endif
            @endif
            @if (isset($item->data['resell']) && $item->data['resell'] && App\Models\Currency\Currency::where('id', $item->resell->flip()->pop())->first() && config('lorekeeper.extensions.item_entry_expansion.resale_function'))
                <div class="col-md">
                    <p><strong>Resale Value:</strong> {!! App\Models\Currency\Currency::find($item->resell->flip()->pop())->display($item->resell->pop()) !!}</p>
                </div>
            @endif
            <div class="col-md-5 col-md">
                <div class="row">
                    @foreach ($item->tags as $tag)
                        @if ($tag->is_active)
                            <div class="col">
                                {!! $tag->displayTag !!}
                            </div>
                            @if ($tag->is_active && View::exists('world.tags._' . $tag->tag))
                                @include('world.tags._' . $tag->tag, ['tag' => $tag])
                            @endif
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
        <div class="world-entry-text">
            @if (isset($item->reference) && $item->reference && config('lorekeeper.extensions.item_entry_expansion.extra_fields'))
                <p>
                    <strong>Reference Link:</strong>
                    <a href="{{ $item->reference }}">
                        {{ $item->reference }}
                    </a>
                </p>
            @endif
            <div class="card mb-2" style="margin-top: 2px;">
                                    <div class="card-body" style="padding-bottom: 0.50rem;">
            {!! $item->parsed_description !!}
            </div>
            </div>
            @if ($item->hasTag('border'))
                <div class="mb-2">
                    <a data-toggle="collapse" href="#border{{ $item->id }}" class="h5">Unlocks Borders <i class="fas fa-caret-down"></i></a>
                    <div class="card collapse mt-1" id="border{{ $item->id }}">
                        <div class="card-body">
                            @if (isset($item->tag('border')->data['all_borders']))
                                <p class="text-center">Each use of this item unlocks <strong>one</strong> random border between all onsite.</p>
                            @else
                                <p class="text-center">Each use of this item unlocks <strong>one</strong> of the following borders randomly.<br>
                                    If one is crossed out, you already have it.</p>
                                <div class="row">
                                    @foreach (parseAssetData($item->tag('border')->data, true) as $type)
                                        @foreach ($type as $border)
                                            <div class="col-md" style="{{ Auth::check() && Auth::user()->hasBorder($border['asset']->id) ? 'text-decoration: line-through; opacity:0.5;' : '' }}">
                                                <img src="{{ $border['asset']->image_url }}" style="height: 3rem; padding-right: .5rem;"> {!! $border['asset'] ? $border['asset']->displayName : '(Deleted Border)' !!}
                                            </div>
                                        @endforeach
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
            @if (((isset($item->uses) && $item->uses) || (isset($item->source) && $item->source) || $item->shop_stock_count || (isset($item->data['prompts']) && $item->data['prompts'])) && config('lorekeeper.extensions.item_entry_expansion.extra_fields'))
                @if (!isset($isPage) || !$isPage)
                    <div class="text-right">
                        <a data-toggle="collapse" href="#item-{{ $item->id }}" class="text-primary">
                            <strong>Show details...</strong>
                        </a>
                    </div>
                @endif
                <div class="collapse {{ isset($isPage) && $isPage ? 'show' : '' }}" id="item-{{ $item->id }}">
                    @if (isset($item->uses) && $item->uses)
                        <p>
                            <strong>Uses:</strong> {{ $item->uses }}
                        </p>
                    @endif
                    @if ((isset($item->source) && $item->source) || $item->shop_stock_count || (isset($item->data['prompts']) && $item->data['prompts']))
                        <h5>Availability</h5>
                        <div class="row">
                            @if (isset($item->source) && $item->source)
                                <div class="col">
                                    <p class="mb-0">
                                        <strong>Source:</strong>
                                    </p>
                                    <p>
                                        {!! $item->source !!}
                                    </p>
                                </div>
                            @endif
                            @if ($item->shop_stock_count)
                                <div class="col">
                                    <p class="mb-0">
                                        <strong>Purchaseable At:</strong>
                                    </p>
                                    <div class="row">
                                        @foreach ($item->shops(Auth::user() ?? null) as $shop)
                                            <div class="col">
                                                <a href="{{ $shop->url }}">
                                                    {{ $shop->name }}
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                            @if (isset($item->data['prompts']) && $item->data['prompts'])
                                <div class="col">
                                    <p class="mb-0">
                                        <strong>Drops From:</strong>
                                    </p>
                                    <div class="row">
                                        @foreach ($item->prompts as $prompt)
                                            <div class="col">
                                                <a href="{{ $prompt->url }}">
                                                    {{ $prompt->name }}
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>

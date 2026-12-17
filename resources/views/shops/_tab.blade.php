
@php
    $hasCategoryTabs = $stock->contains(function ($categoryItems) {
        $firstItem = $categoryItems->first();

        return !(
            $firstItem instanceof \App\Models\Item\Item
            && $categoryItems->pluck('subcategory')->filter()->isNotEmpty()
        );
    });
@endphp

<div class="card character-bio {{ $loop->last ? '' : 'mb-3' }}">
    @if ($stock->count() > 1 || $hasCategoryTabs)
        <div class="card-header mb-2">
            <ul class="nav nav-tabs card-header-tabs ml-0">
                @if ($stock->count() > 1)
                    <li class="nav-item">
                        <a class="nav-link active" id="categoryTab-all" data-toggle="tab" href="#category-all" role="tab">
                            All Items
                        </a>
                    </li>
                @endif

                @foreach ($stock as $categoryId => $categoryItems)
                    @php
                        $firstItem = $categoryItems->first();
                        $hasSubcategories = $firstItem instanceof \App\Models\Item\Item
                            && $categoryItems->pluck('subcategory')->filter()->isNotEmpty();
                    @endphp

                    @if (!$hasSubcategories)
                        <li class="nav-item ">
                            <a class="nav-link {{ $stock->count() == 1 ? 'active' : '' }}" id="categoryTab-{{ $categoryId }}" data-toggle="tab" href="#category-{{ $categoryId }}" role="tab">
                                {!! isset($firstItem->category) ? $firstItem->category->name : 'Miscellaneous' !!}
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card-body tab-content pt-0">
        @if ($stock->count() > 1)
            <div class="tab-pane fade show active" id="category-all" role="tabpanel">
                @foreach ($stock as $categoryId => $categoryItems)
                    @php
                        $firstItem = $categoryItems->first();
                        $hasSubcategories = $firstItem instanceof \App\Models\Item\Item
                            && $categoryItems->pluck('subcategory')->filter()->isNotEmpty();
                    @endphp

                    <div class="mt-2">
                        @if (!$hasSubcategories)
                            <div class="card-header pb-0">
                                <h5>
                                    {!! isset($firstItem->category) ? $firstItem->category->name : 'Miscellaneous' !!}
                                </h5>
                            </div>
                        @endif

                        <div class="card-body mt-0 mb-0">
                            @foreach ($categoryItems->chunk(4) as $chunk)
                                <div class="row mb-3 justify-content-center text-center">
                                    @foreach ($chunk as $item)
                                        <div class="col-sm-3 col-6 text-center inventory-item" data-id="{{ $item->pivot->id }}">
                                            @if ($item->has_image)
                                                <div class="mb-1">
                                                    <a href="#" class="inventory-stack">
                                                        <img src="{{ $item->imageUrl }}" alt="{{ $item->name }}" class="img-fluid" />
                                                    </a>
                                                </div>
                                            @endif

                                            @if (config('lorekeeper.extensions.item_entry_expansion.extra_fields'))
                                                @if (isset($item->rarity) && $item->rarity)
                                                    <div class="mb-2 badge pl-3 pr-3" style="border-radius:2em; {{ $item->rarity->color ? 'background-color: hsla(from #' . $item->rarity->color . ' h s l / 0.2);' : '' }}">
                                                        <p class="mb-1 mt-1">
                                                            <span class="rarity-name">{!! $item->rarity->displayName !!}</span>
                                                        </p>
                                                    </div>
                                                @endif
                                            @endif

                                            <div>
                                                <a href="#" class="inventory-stack inventory-stack-name">
                                                    <strong>{{ $item->name }}</strong>
                                                </a>
                                                <div>
                                                    <strong>Cost: </strong>
                                                    {!! $shop->displayStockCosts($item->pivot->id) ?? 'Free' !!}
                                                </div>

                                                @if ($item->pivot->is_limited_stock)
                                                    <div>Stock: {{ $item->pivot->quantity }}</div>
                                                @endif

                                                @if ($item->pivot->purchase_limit)
                                                    <div class="text-danger">
                                                        Max {{ $item->pivot->purchase_limit }}
                                                        @if ($item->pivot->purchase_limit_timeframe !== 'lifetime')
                                                            {{ $item->pivot->purchase_limit_timeframe }}
                                                        @endif per user
                                                    </div>
                                                @endif

                                                @if ($item->pivot->disallow_transfer)
                                                    <div class="text-danger">Cannot be transferred after purchase</div>
                                                @endif

                                                @if ($item->pivot->is_timed_stock)
                                                    <div class="text-info">Available for a limited time!</div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        @foreach ($stock as $categoryId => $categoryItems)
            @php
                $firstItem = $categoryItems->first();
                $isItemCategory = $firstItem instanceof \App\Models\Item\Item;
                $subcategories = $isItemCategory
                    ? $categoryItems->pluck('subcategory')
                        ->filter()
                        ->unique('id')
                        ->sortByDesc('sort')
                    : collect();
            @endphp

            <div class="tab-pane fade {{ $stock->count() == 1 ? 'show active' : '' }}" id="category-{{ $categoryId }}" role="tabpanel">

                @if ($subcategories->count())
                    <div class="card-header border-top-0">
                        <ul class="nav nav-tabs card-header-tabs">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#subcategory-all-{{ $categoryId }}" role="tab">
                                    All {{ $firstItem->category ? $firstItem->category->name : 'Items' }}
                                </a>
                            </li>

                            @foreach ($subcategories as $subcategory)
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#subcategory-{{ $categoryId }}-{{ $subcategory->id }}" role="tab">
                                        {{ $subcategory->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="tab-content">
                    <div class="tab-pane fade show active" id="subcategory-all-{{ $categoryId }}" role="tabpanel">
                        @foreach ($categoryItems->chunk(4) as $chunk)
                            <div class="row mb-3 justify-content-center text-center">
                                @foreach ($chunk as $item)
                                    <div class="col-sm-3 col-6 text-center inventory-item" data-id="{{ $item->pivot->id }}">
                                        @if ($item->has_image)
                                            <div class="mb-1">
                                                <a href="#" class="inventory-stack">
                                                    <img src="{{ $item->imageUrl }}" alt="{{ $item->name }}" class="img-fluid" />
                                                </a>
                                            </div>
                                        @endif

                                        @if (config('lorekeeper.extensions.item_entry_expansion.extra_fields'))
                                            @if (isset($item->rarity) && $item->rarity)
                                                <div class="mb-2 badge pl-3 pr-3" style="border-radius:2em; {{ $item->rarity->color ? 'background-color: hsla(from #' . $item->rarity->color . ' h s l / 0.2);' : '' }}">
                                                    <p class="mb-1 mt-1">
                                                        <span class="rarity-name">{!! $item->rarity->displayName !!}</span>
                                                    </p>
                                                </div>
                                            @endif
                                        @endif

                                        <div>
                                            <a href="#" class="inventory-stack inventory-stack-name">
                                                <strong>{{ $item->name }}</strong>
                                            </a>
                                            <div>
                                                <strong>Cost: </strong>
                                                {!! $shop->displayStockCosts($item->pivot->id) ?? 'Free' !!}
                                            </div>

                                            @if ($item->pivot->is_limited_stock)
                                                <div>Stock: {{ $item->pivot->quantity }}</div>
                                            @endif

                                            @if ($item->pivot->purchase_limit)
                                                <div class="text-danger">
                                                    Max {{ $item->pivot->purchase_limit }}
                                                    @if ($item->pivot->purchase_limit_timeframe !== 'lifetime')
                                                        {{ $item->pivot->purchase_limit_timeframe }}
                                                    @endif per user
                                                </div>
                                            @endif

                                            @if ($item->pivot->disallow_transfer)
                                                <div class="text-danger">Cannot be transferred after purchase</div>
                                            @endif

                                            @if ($item->pivot->is_timed_stock)
                                                <div class="text-info">Available for a limited time!</div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>

                    @foreach ($subcategories as $subcategory)
                        <div class="tab-pane fade" id="subcategory-{{ $categoryId }}-{{ $subcategory->id }}" role="tabpanel">
                            @php
                                $subcategoryItems = $categoryItems->where('item_subcategory_id', $subcategory->id);
                            @endphp

                            @foreach ($subcategoryItems->chunk(4) as $chunk)
                                <div class="row mb-3 justify-content-center text-center">
                                    @foreach ($chunk as $item)
                                        <div class="col-sm-3 col-6 text-center inventory-item" data-id="{{ $item->pivot->id }}">
                                            @if ($item->has_image)
                                                <div class="mb-1">
                                                    <a href="#" class="inventory-stack">
                                                        <img src="{{ $item->imageUrl }}" alt="{{ $item->name }}" class="img-fluid" />
                                                    </a>
                                                </div>
                                            @endif

                                            @if (config('lorekeeper.extensions.item_entry_expansion.extra_fields'))
                                                @if (isset($item->rarity) && $item->rarity)
                                                    <div class="mb-2 badge pl-3 pr-3" style="border-radius:2em; {{ $item->rarity->color ? 'background-color: hsla(from #' . $item->rarity->color . ' h s l / 0.2);' : '' }}">
                                                        <p class="mb-1 mt-1">
                                                            <span class="rarity-name">{!! $item->rarity->displayName !!}</span>
                                                        </p>
                                                    </div>
                                                @endif
                                            @endif

                                            <div>
                                                <a href="#" class="inventory-stack inventory-stack-name">
                                                    <strong>{{ $item->name }}</strong>
                                                </a>
                                                <div>
                                                    <strong>Cost: </strong>
                                                    {!! $shop->displayStockCosts($item->pivot->id) ?? 'Free' !!}
                                                </div>

                                                @if ($item->pivot->is_limited_stock)
                                                    <div>Stock: {{ $item->pivot->quantity }}</div>
                                                @endif

                                                @if ($item->pivot->purchase_limit)
                                                    <div class="text-danger">
                                                        Max {{ $item->pivot->purchase_limit }}
                                                        @if ($item->pivot->purchase_limit_timeframe !== 'lifetime')
                                                            {{ $item->pivot->purchase_limit_timeframe }}
                                                        @endif per user
                                                    </div>
                                                @endif

                                                @if ($item->pivot->disallow_transfer)
                                                    <div class="text-danger">Cannot be transferred after purchase</div>
                                                @endif

                                                @if ($item->pivot->is_timed_stock)
                                                    <div class="text-info">Available for a limited time!</div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>

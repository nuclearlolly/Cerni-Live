@extends('shops.layout')

@section('shops-title')
    {{ $shop->name }}
@endsection

@if ($shop->has_image)
    @section('meta-img')
        {{ $shop->shopImageUrl }}
    @endsection
@endif

@section('shops-content')
    <x-admin-edit title="Shop" :object="$shop" />
    {!! breadcrumbs(['Shops' => 'shops', $shop->name => $shop->url]) !!}

    <h1>
        @if ($shop->has_image)
            <img src="{{ $shop->shopImageUrl }}" style="max-width:5%" alt="{{ $shop->name }}" />
        @endif
        {{ $shop->name }}
    </h1>

    @if ($shop->use_coupons)
        <div class="alert alert-success">You can use coupons in this store!</div>
        @if ($shop->allowed_coupons && count($shop->allowed_coupons))
            <div class="alert alert-info">You can use the following coupons: @foreach ($shop->allAllowedCoupons as $coupon)
                    {!! $coupon->displayName !!}{{ $loop->last ? '' : ', ' }}
                @endforeach
            </div>
        @endif
    @endif

    <div class="text-center">
        <p>{!! $shop->parsed_description !!}</p>
    </div>
    @if (isset($shop->quotes) && $shop->quotes)
        <div class="row align-items-center justify-content-center" style="padding-bottom:18px;">
            <div class="col-md-3 text-center speech-icon">
                <img id="shopQuoteImage" class="img-fluid img-thumbnail" style="width:190px; height:190px;">
            </div>
            <div class="col-md-8">
                <div class="speech card" style="padding-top:0px;">
                    <div class="quote-display card-body">
                        <p class="quote mb-0"></p>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @foreach ($stocks as $type => $stock)
        @if (Settings::get('shop_type'))
            @include('shops._tab', ['items' => $stock, 'shop' => $shop])
        @else
            @foreach ($stock as $categoryId => $categoryItems)
                @php
                    $visible = '';
                    if (isset($categoryItems->first()->category) && method_exists($categoryItems->first()->category, 'is_visible') && !$categoryItems->first()->category->is_visible) {
                        $visible = '<i class="fas fa-eye-slash mr-1"></i>';
                    }
                @endphp
                <div class="card mb-3 inventory-category">
                    <h5 class="card-header inventory-header text-center">
                        {!! isset($categoryItems->first()->category) ? '<a href="' . $categoryItems->first()->category->searchUrl . '">' . $visible . $categoryItems->first()->category->name . '</a>' : 'Miscellaneous' !!}
                    </h5>
                    <div class="card-body inventory-body">
                        @foreach ($categoryItems->chunk(4) as $chunk)
                            <div class="row mb-3 justify-content-center text-center">
                                @foreach ($chunk as $item)
                                    <div class="col-sm-3 col-6 text-center inventory-item" data-id="{{ $item->pivot->id }}">
                                        @if ($item->has_image)
                                            <div class="mb-1">
                                                <a href="#" class="inventory-stack"><img src="{{ $item->imageUrl }}" alt="{{ $item->name }}" /></a>
                                            </div>
                                        @endif
                                        @if (config('lorekeeper.extensions.item_entry_expansion.extra_fields'))
                                            @if (isset($item->rarity) && $item->rarity)
                                                <div class= "mb-2 badge pl-3 pr-3" style="border-radius:2em; {{ $item->rarity->color ? 'background-color: hsla(from #' . $item->rarity->color . ' h s l / 0.2);' : '' }}">
                                                    <p class="mb-1 mt-1">
                                                        <span class="rarity-name">{!! $item->rarity->displayName !!}</span>
                                                    </p>
                                                </div>
                                            @endif
                                        @endif
                                        <div>
                                            <a href="#" class="inventory-stack inventory-stack-name"><strong>{{ $item->name }}</strong></a>
                                            <div><strong>Cost: </strong> {!! $shop->displayStockCosts($item->pivot->id) ?? 'Free' !!}</div>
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
        @endif
    @endforeach
@endsection
@section('scripts')
    <script>
        $(document).ready(function() {
            $('.inventory-item').on('click', function(e) {
                e.preventDefault();

                loadModal("{{ url('shops/' . $shop->id) }}/" + $(this).data('id'), 'Purchase Item');
            });

            @if (isset($shop->quotes) && $shop->quotes)
                var $quoteDisplay = $(".quote-display .quote");
                var speed = 25;

                function typeWriterEffect(text, i) {
                    if (i < (text.length)) {
                        $quoteDisplay.html(text.substring(0, i + 1));

                        setTimeout(function() {
                            typeWriterEffect(text, i + 1)
                        }, speed);
                    }
                }

                function displayQuote(i, text) {
                    if (typeof text[i] == 'undefined') {
                        setTimeout(function() {
                            displayQuote(0, text);
                        }, 2000);
                    }

                    if (i < text[i].length) {
                        typeWriterEffect(text[i], 0);
                    }
                }

                var quoteData = @json($shop->randomQuote);
                displayQuote(0, [quoteData.quote]);

                $('#shopQuoteImage').attr('src', quoteData.image);
            @endif
        });
    </script>
@endsection

@php
    $weather = \App\Models\Weather\Weather::where('id', Settings::get('site_weather'))->first();
    $season = \App\Models\Weather\WeatherSeason::where('id', Settings::get('site_season'))->first();
@endphp
<ul class="text-center">
    <li class="sidebar-header"><a href="https://www.cerniarpg.com/world/seasons" class="card-link"><i class="fas fa-star fa-shake-icon mr-2"></i> Current Season:</a></li>

    <li class="sidebar-section p-2" style="padding-top: 5px !important;">
        <h4>{!! $season->displayName !!}</h4>
        @if ($season->has_image)
            <img src="{{ $season->imageUrl }}" alt="{{ $season->name }}" class="img-thumbnail" />
        @endif
        @if ($season->summary)
            <div class="text-muted"><i>" {!! $season->summary !!} " </i></div>
        @endif
    </li>
</ul>

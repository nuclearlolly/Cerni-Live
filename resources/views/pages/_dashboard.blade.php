@include('widgets._online_count')
@include('widgets._dashboard_guide')
<div class="row justify-content-center align-items-center">
    <div class="col-md-2 text-center">
        <img src="/images/avatars/{{ Auth::user()->avatar }}" class="img-fluid img-move rounded" style="max-height:170px" alt="{{ Auth::user()->name }}'s Avatar" />
    </div>
    <div class="col-md-4">
        <h4><img class="img-fluid img-move" style="max-width:30px;" src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA"> Welcome back</h4>
        <h2>{!! Auth::user()->displayName !!}!</h2>
    </div>
    <div class="col-6 col-md-2 text-center align-items-center" style="margin-bottom:10px; padding:0px !important;">
        <a href="{{ url(__('dailies.dailies')) }}"><img class="img-fluid img-move" src="http://localhost:8000/images/currency.png" style="height:120px; width:120px," /></a>
        <h5 class="card-title"><a href="{{ url(__('dailies.dailies')) }}">My characters</a></h5>
    </div>
    <div class="col-6 col-md-2 text-center align-items-center" style="margin-bottom:10px; padding:0px !important;">
        <a href="{{ url('prompts/prompts') }}"><img class="img-fluid img-move" src="https://f2.toyhou.se/file/f2-toyhou-se/images/118407844_IIPwdBuszpzfiyS.png" style="height:120px; width:120px" /></a>
        <h5 class="card-title"><a href="{{ url('prompts/prompts') }}">My Inventory</a></h5>
    </div>
    <div class="col-6 col-md-2 text-center align-items-center" style="margin-bottom:10px; padding:0px !important;">
        <a href="{{ url(__('dailies.dailies')) }}"><img class="img-fluid img-move" src="https://f2.toyhou.se/file/f2-toyhou-se/images/118391506_Pr1gpCfxG8A04cJ.png?1776214952" style="height:120px; width:120px" /></a>
        <h5 class="card-title"><a href="{{ url(__('dailies.dailies')) }}">My Bank</a></h5>
    </div>
</div>
<div class="card text-center" style="margin-bottom: 15px;">
    <div class="card-header" style="padding-bottom:0px;">
        <h5><i class="fas fa-users"></i> User Ads</h5>
    </div>
    <div class="card-body" style="padding-top:0px;">
        @include('layouts._user_ads')
        <div class="col-12"><a class="float-right" href="{{ url('user_ads') }}">View all Recent User Ads...</a></div>
    </div>
</div>
<div class="row align-items-stretch">
    <div class="col-md-8 pr-lg-2 d-flex">
        <div class="w-100 d-flex flex-column">
            @include('widgets._carousel')
            <hr class="mb-1" style="margin-top:10px;">
            <div class="flex-grow-1 d-flex">
                @include('widgets._news', ['textPreview' => true])
            </div>
        </div>
    </div>
    <div class="col-md-4 pl-lg-2 d-flex mt-3 mt-md-0">
        <div class="w-100 h-100 d-flex">
            <div class="w-100 h-100">
                @include('widgets._sales')
            </div>
        </div>
    </div>
</div>
<div class="row align-items-stretch" style="padding-top:15px;">
    <div class="col-lg-6 mb-2 d-flex pr-lg-2">
        @include('widgets._recent_gallery_submissions', [
            'gallerySubmissions' => $gallerySubmissions
        ])
    </div>
    <div class="col-lg-6 mb-2 d-flex pl-lg-2">
        <div class="card text-center w-100 h-100">
            <div class="card-header">
                <h4><i class="fas fa-star"></i> Recent Characters Submitted</h4>
            </div>
            <div class="card-body d-flex flex-column">
                @php
                $characters = App\Models\Character\Character::select('characters.*')
                    ->join('character_images', 'character_images.id', '=', 'characters.character_image_id')
                    ->orderBy('character_images.created_at', 'DESC')
                    ->myo()
                    ->where('characters.is_visible', 1)
                    ->take(6)
                    ->get()
                    ->chunk(2);
                @endphp
                <div id="newCharactersCarousel"
                 class="carousel slide"
                 data-ride="carousel"
                 data-interval="5000">
                <div class="carousel-inner">
                    @foreach($characters as $slideIndex => $slide)
                        <div class="carousel-item {{ $slideIndex == 0 ? 'active' : '' }}">
                            <div class="row flex-grow-1">
                                @foreach($slide as $character)
                                    <div class="col-md-6 col-6 mb-3">
                                        <div class="text-center">
                                            <a href="{{ $character->url }}">
                                                <div class="shine-thumb-container">
                                                    <img src="{{ $character->image->thumbnailUrl }}"
                                                         class="img-thumbnail"
                                                         alt="{{ $character->slug }}">
                                                </div>
                                            </a>
                                        </div>
                                        <div class="mt-1">
                                            <a href="{{ $character->url }}" class="h5 mb-0">
                                                {{ $character->slug }}
                                            </a>
                                        </div>
                                        {!! config('lorekeeper.extensions.badges_on_user_character_page') ? $character->miniBadge : '' !!}
                                        <div class="small">
                                            {!! $character->image->species_id ? $character->image->species->displayName : 'No Species' !!}
                                            ・{!! $character->displayOwner !!}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
                <a class="carousel-control-prev"
                   href="#newCharactersCarousel"
                   role="button"
                   data-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                    <span class="sr-only">Previous</span>
                </a>
                <a class="carousel-control-next"
                   href="#newCharactersCarousel"
                   role="button"
                   data-slide="next">
                    <span class="carousel-control-next-icon"></span>
                    <span class="sr-only">Next</span>
                </a>
                </div>
                <div class="mt-auto text-right">
                    <a href="/masterlist">
                        View all Recent Character Submissions...
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>
@include('widgets._recent_watching_submissions', ['gallerySubmissions' => $watchedSubmissions])

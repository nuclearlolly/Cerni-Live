@include('widgets._online_count')
@include('widgets._dashboard_guide')
<div class="row justify-content-center align-items-center">
    <div class="col-md-2 text-center">
        <img src="/images/avatars/{{ Auth::user()->avatar }}" class="img-fluid rounded" style="max-height:170px" alt="{{ Auth::user()->name }}'s Avatar" />
    </div>
    <div class="col-md-4">
        <h4>Welcome back</h4>
        <h2>{!! Auth::user()->displayName !!}!</h2>
    </div>
    <div class="col-6 col-md-2 text-center align-items-center" style="margin-bottom:10px; padding:0px !important;">
        <a href="{{ url(__('dailies.dailies')) }}"><img class="img-fluid" src="http://localhost:8000/images/currency.png" style="height:120px; width:120px," /></a>
        <h5 class="card-title"><a href="{{ url(__('dailies.dailies')) }}">My characters</a></h5>
    </div>
    <div class="col-6 col-md-2 text-center align-items-center" style="margin-bottom:10px; padding:0px !important;">
        <a href="{{ url('prompts/prompts') }}"><img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/118407844_IIPwdBuszpzfiyS.png" style="height:120px; width:120px" /></a>
        <h5 class="card-title"><a href="{{ url('prompts/prompts') }}">My Inventory</a></h5>
    </div>
    <div class="col-6 col-md-2 text-center align-items-center" style="margin-bottom:10px; padding:0px !important;">
        <a href="{{ url(__('dailies.dailies')) }}"><img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/118391506_Pr1gpCfxG8A04cJ.png?1776214952" style="height:120px; width:120px" /></a>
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
<div class="row d-flex align-items-stretch">
    <div class="col-md-8 mb-2">
        @include('widgets._carousel')
        <hr class="mb-1 align-items-center" style="margin-top: 15px;">
        @include('widgets._news', ['textPreview' => true])
    </div>
    <div class="col-md-4 align-items-center">
        @include('widgets._sales')
    </div>
</div>
@include('widgets._recent_gallery_submissions', ['gallerySubmissions' => $gallerySubmissions])
<div class="card text-center">
    <div class="card-header" style="padding-bottom:0px;">
        <h4><i class="fas fa-star"></i> Recent Characters Submitted</h4>
    </div>
    <div class="card-body">
        <div class="row">
            @foreach ($character = App\Models\Character\Character::select('characters.*')->join('character_images', 'character_images.id', '=', 'characters.character_image_id')->orderBy('character_images.created_at', 'DESC')->myo()->where('characters.is_visible', 1)->take(4)->get() as $character)
                <div class="col-md-3 col-6" style="padding-left:5px; padding-right:5px;">
                    <div class="text-center">
                        <a href="{{ $character->url }}"><img src="{{ $character->image->thumbnailUrl }}" class="img-thumbnail" alt="{{ $character->slug }}" /></a>
                    </div>
                    <div class="mt-1">
                        <a href="{{ $character->url }}" class="h5 mb-0">
                            @if (!$character->is_visible)
                                <i class="fas fa-eye-slash"></i>
                            @endif {{ $character->slug }}
                        </a>
                    </div>
                    <div class="small">
                        {!! $character->image->species_id ? $character->image->species->displayName : 'No Species' !!}・{!! $character->displayOwner !!}
                    </div>
                </div>
            @endforeach
            <div class="col-12"><a class="float-right" href="gallery/all">View all Recent Character Submissions...</a></div>
        </div>
    </div>
</div>
@include('widgets._recent_watching_submissions', ['gallerySubmissions' => $watchedSubmissions])

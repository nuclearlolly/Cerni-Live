
@if ($deactivated)
    <div style="filter:grayscale(1); opacity:0.75">
@endif

<div class="header"><img class="header-img" style="border: 7px double #FFE9EF; border-radius: 20px; background-image: url('{{ $user->profileImgUrl }}'); background-position: top middle; text-align: center; background-size: cover;"></div>

<div class="profile-section">
    <div class="profile-avatar-wrapper">
        @if (isset($user->profile->status_message) && $user->profile->status_message)
            <div class="status-message">
                {{ $user->profile->status_message }}
                <div class="status-set small">
                    Updated {!! pretty_date($user->profile->status_set_on) !!}
                </div>
            </div>
        @endif

        @if (isset($user->border))
            <div class="pfp avatar rounded img-move" style="border:0px !important;">{!! $user->userBorder() !!}</div>
        @else
            <div class="pfp"><img class="avatar rounded img-move" src="/images/avatars/{{ $user->avatar }}"></div>
        @endif
    </div>

    <div class="username">
        <div class="d-flex align-items-baseline flex-wrap">
            <h1 class="mb-0 mr-2">
                {!! $user->displayName !!}
            </h1>
            <h5 class="mb-0 d-flex align-items-center mr-2">
                @if ($user->profile->pronouns)
                    <span class="mr-2">{{ $user->profile->pronouns }}</span>
                @endif
                <span>
                    {!! $user->isOnline() !!}
                </span>
            </h5>
            <h1 class="mb-0" style="line-height: 1;">
                <a href="{{ url('reports/new?url=') . $user->url }}">
                    <i class="fas fa-exclamation-triangle fa-xs" data-toggle="tooltip" title="Click here to report this user." style="opacity: 50%; font-size: 0.5em;"></i>
                </a>
            </h1>
            @if (Auth::check() && Auth::user()->id != $user->id)
                {!! Form::open(['route' => ['user.watch', $user->id], 'class' => 'd-inline ml-2']) !!}
                <button type="submit" class="btn {{ Auth::user()->isWatching($user->id) ? 'btn-outline-danger' : 'btn-primary' }}">
                    <i class="fas {{ Auth::user()->isWatching($user->id) ? 'fa-eye-slash' : 'fa-eye' }} mr-1"></i>
                    {{ Auth::user()->isWatching($user->id) ? 'Unwatch' : 'Watch' }}
                </button>
                {!! Form::close() !!}
            @endif
        </div>
    </div>
</div>

<div class="card" style="margin-bottom:15px;">
    <div class="card-header no-gutters justify-content-center" style="display: flex;justify-content: space-between;padding: 10px;margin-bottom: 10px;">
        <div class="col col-md-1 text-center">
            <i class="fas fa-users"></i> {!! $user->rank->displayName !!}
        </div>

        <div class="col col-md-2 text-center">
            <i class="fas fa-link"></i>&nbsp;&nbsp;{!! $user->displayAlias !!}
        </div>

        <div class="col col-md-2 text-center">
            <i class="fas fa-calendar-alt"></i>&nbsp;&nbsp;{!! format_date($user->created_at, false) !!}
        </div>

        @if ($user->birthdayDisplay && isset($user->birthday))
            <div class="col col-md-2 text-center">
                <i class="fas fa-birthday-cake"></i> {!! $user->birthdayDisplay !!}
            </div>
        @endif

        @if ($user->settings->is_fto)
            <span class="badge badge-success" data-toggle="tooltip" title="This user has not owned any characters from this world before.">FTO</span>
        @endif
    </div>
    @if (isset($user->profile->parsed_text))
        <button class="collapsible text-center" style="padding-top:0px;">
            <h5 style="margin-bottom: 0rem;"> Show Profile ▾</h5>
        </button>
        <div class="content" style="border-bottom-right-radius: 0em; border-bottom-left-radius: 0em; padding-left: 30px; padding-right: 30px; background-color: #5114a200;">
            {!! $user->profile->parsed_text !!}
        </div>
    @endif
    @if (Settings::get('event_teams') && $user->settings->team)
        <div class="text-center">
            <a href="{{ url('event-tracking') }}">
                @if ($user->settings->team->has_image)
                    <img src="{{ $user->settings->team->imageUrl }}" class="mw-100" />
                @endif
                <h5>{{ $user->settings->team->name }}</h5>
            </a>
        </div>
    @endif
</div>

<div class="row d-flex align-items-stretch">
    <div class="col-md-2 d-flex" style="margin-bottom:15px;">
        <div class="card profile-assets-card flex-fill">
            <div class="card-header text-center">
                <h5><i class="fas fa-piggy-bank"></i> Bank</h5>
            </div>
            <div class="card-body text-center">
                <div class="profile-assets-content">
                    @foreach ($user->getCurrencies(false, false, Auth::user() ?? null) as $currency)
                        <div>{!! $currency->display($currency->quantity) !!}</div>
                    @endforeach
                </div>
                <div class="text-right"><a href="{{ $user->url . '/bank' }}">View all...</a></div>
            </div>
        </div>
    </div>
    <div class="col mb-4 align-items-center" style="padding-left: 0px !important; margin-bottom: 15px !important;">
        <div class="card profile-inventory profile-assets-card" style="margin-bottom:15px;">
            <div class="card-header text-center" style="padding-bottom:0px;">
                <h5><i class="fas fa-award"></i> Awards</h5>
            </div>
            <div class="card-body text-center">
                <div class="profile-assets-content">
                    @if (count($awards))
                        <div class="row justify-content-center">
                            @foreach ($awards as $award)
                                <div class="col-md-3 col-6 profile-inventory-item">
                                    @if ($award->imageUrl)
                                        <img class="img-fluid" src="{{ $award->imageUrl }}" class="img-fluid" data-toggle="tooltip" title="{{ $award->name }}" />
                                    @else
                                        <p>{{ $award->name }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div>No awards earned.</div>
                    @endif
                </div>
                <div class="row mt-2">
                    <div class="col text-right float-right"><a href="{{ $user->url . '/awardcase' }}">View all...</a></div>
                </div>
            </div>
        </div>
        <div class="card profile-inventory profile-assets-card">
            <div class="card-header text-center" style="padding-bottom:0px;">
                <h5><i class="fas fa-box"></i> Inventory</h5>
            </div>
            <div class="card-body text-center">
                <div class="profile-assets-content">
                    @if (count($items))
                        <div class="row justify-content-center">
                            @foreach ($items as $item)
                                <div class="col-md-3 col-6 profile-inventory-item">
                                    @if ($item->imageUrl)
                                        <img class="img-fluid" src="{{ $item->imageUrl }}" data-toggle="tooltip" title="{{ $item->name }}" alt="{{ $item->name }}" />
                                    @else
                                        <p>{{ $item->name }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div>No items owned.</div>
                    @endif
                </div>
                <div class="row mt-2">
                    <div class="col text-left float-left"><a href="{{ $user->url . '/record-book' }}"><i class="fas fa-book" style="opacity: 75%;"></i> Record Book</a></div>
                    <div class="col text-right float-right"><a href="{{ $user->url . '/inventory' }}">View all...</a></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card-deck mb-3 profile-assets" style="clear:both;">
    <div class="card profile-assets-card" style="margin-right: 4px;">
        <div class="card-header text-center">
            <h5><i class="fas fa-book-open"></i> Collections</h5>
        </div>
        <div class="card-body text-center">
            <div class="profile-assets-content">
                @if (count($collections))
                    <div class="row justify-content-center">
                        @foreach ($collections as $collection)
                            <div class="col-md-4 col-6 profile-inventory-item">
                                @if ($collection->imageUrl)
                                    <img class="img-fluid" src="{{ $collection->imageUrl }}" data-toggle="tooltip" title="{{ $collection->name }}" alt="{{ $collection->name }}" />
                                @else
                                    <p>{{ $collection->name }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div>No collections completed.</div>
                @endif
            </div>
            <div class="text-right"><a href="{{ $user->url . '/collection-logs' }}">View all...</a></div>
        </div>
    </div>
    <div class="card profile-inventory profile-assets-card" style="margin-leftt: 4px;">
        <div class="card-header text-center">
            <h5><i class="fas fa-cat"></i> Pets</h5>
        </div>
        <div class="card-body text-center">
            <div class="profile-assets-content">
                @if (count($pets))
                    <div class="row justify-content-center">
                        @foreach ($pets as $pet)
                            <div class="col-md-4 col-6 profile-inventory-item">
                                <a href="{{ url($user->url . '/pets') }}" class="inventory-stack">
                                    @if ($pet->has_image)
                                        <img class="img-fluid" src="{{ $pet->image($pet->pivot->id) }}" data-toggle="tooltip" title="{{ $pet->pivot->pet_name ? $pet->pivot->pet_name . ' (' . $pet->name . ')' : $pet->name }}"
                                            alt="{{ $pet->pivot->pet_name ? $pet->pivot->pet_name . ' (' . $pet->name . ')' : $pet->name }}" />
                                    @else
                                        <p>
                                            @if (!$pet->is_visible)
                                                <i class="fas fa-eye-slash mr-1"></i>
                                            @endif
                                            {{ $pet->name }}
                                        </p>
                                    @endif
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div>No pets owned.</div>
                @endif
            </div>
            <div class="text-right"><a href="{{ $user->url . '/pets' }}">View all...</a></div>
        </div>
    </div>
</div>

<div class="card" style="margin-bottom:15px;">
    <div class="card-header text-center">
        <h2><a href="{{ $user->url . '/characters' }}"><i class="fas fa-star"></i> Characters</a>
            @if (isset($sublists) && $sublists->count() > 0)
                @foreach ($sublists as $sublist)
                    / <a href="{{ $user->url . '/sublist/' . $sublist->key }}">{{ $sublist->name }}</a>
                @endforeach
            @endif
        </h2>
    </div>
    <div class="card-body">
        @foreach ($characters->take(4)->get()->chunk(4) as $chunk)
            <div class="row mb-4 justify-content-center">
                @foreach ($chunk as $character)
                    <div class="col-md-3 col-6 text-center">
                        <div>
                            @if ((Auth::check() && Auth::user()->settings->content_warning_visibility == 0 && isset($character->character_warning)) || (isset($character->character_warning) && !Auth::check()))
                                <div class="shine-thumb-container">
                                    <a href="{{ $character->url }}"><img src="{{ asset('images/content-warning.png') }}" class="img-thumbnail" alt="Content Warning - {{ $character->fullName }}" /></a>
                                </div>
                            @else
                                <div class="shine-thumb-container">
                                    <a href="{{ $character->url }}"><img src="{{ $character->image->thumbnailUrl }}" class="img-thumbnail" alt="{{ $character->fullName }}" /></a>
                                </div>
                            @endif
                        </div>
                        <div class="mt-1">
                            <a href="{{ $character->url }}" class="h5 mb-0">
                                @if (!$character->is_visible)
                                    <i class="fas fa-eye-slash"></i>
                                @endif {{ Illuminate\Support\Str::limit($character->fullName, 20, $end = '...') }}
                            </a>
                        </div>
                        {!! config('lorekeeper.extensions.badges_on_user_character_page') ? $character->miniBadge : '' !!}
                        <div class="small">
                            {!! $character->image->species_id ? $character->image->species->displayName : 'No Species' !!} ・ {!! $character->image->rarity_id ? $character->image->rarity->displayName : 'No Rarity' !!} ・ {!! $character->displayOwner !!}
                            @if (count($character->image->content_warnings ?? []) && (!Auth::check() || (Auth::check() && Auth::user()->settings->content_warning_visibility < 2)))
                                <p class="mb-0"><span class="text-danger mr-1"><strong>Character Warning:</strong></span> {{ implode(', ', $character->image->content_warnings) }}</p>
                            @endif
                        </div>
                        @if ((Auth::check() && Auth::user()->settings->content_warning_visibility < 2 && isset($character->character_warning)) || (isset($character->character_warning) && !Auth::check()))
                            <div class="small">
                                <p><span class="text-danger"><strong>Character Warning:</strong></span> {!! nl2br(htmlentities($character->character_warning)) !!}</p>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endforeach
        <div class="text-right"><a href="{{ $user->url . '/characters' }}">View all...</a></div>
    </div>
    @if ($user->settings->allow_profile_comments)
</div>
<div class="card" style="border-top-right-radius: 1.8em; border-top-left-radius: 1.7em; box-shadow: 0px 0px 6px 3px rgba(70, 0, 136, 0.08); padding-bottom: 0px;">
    <button class="collapsible text-center">
        <h5 style="margin-bottom: 0rem;">Show Comments ▾</h5>
    </button>
    <div class="content" style="border-bottom-right-radius: 0em; border-bottom-left-radius: 0em; padding-left: 30px;
  padding-right: 30px; background-color: #5114a200;">
        <hr>
        @comments(['model' => $user->profile, 'perPage' => 5])
    </div>
</div>
@endif

@if ($deactivated)
    </div>
@endif

<style>
    body.modal-open .main-content {
        backdrop-filter: none;
    }

    .header-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .avatar {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .header {
        width: 100%;
        height: 250px;
        background-size: cover;
        background-position: center;
        border-radius: 15px;
    }

    .profile-section {
        display: flex;
        align-items: center;
        gap: 20px;
        padding-left: 40px;
        padding-top: 40px;
        padding-bottom: 10px;
        margin-top: -40px;
    }

    .profile-avatar-wrapper {
        display: flex;
        flex-direction: column;
        align-items: center;
        flex: 0 0 160px;
        width: 160px;
        height: auto;
        margin-top: -100px;
    }

    .profile-avatar-wrapper .status-message {
        position: relative;
        top: auto;
        left: auto;
        right: auto;
        bottom: auto;
        transform: none;
        width: max-content;
        max-width: 90vw;
        margin: 0 auto 8px;
        z-index: 5;
    }

    .pfp {
        width: 160px;
        height: 160px;
        flex-shrink: 0;
        border-radius: 50%;
        background-size: cover;
        background-position: center;
    }

    .about-box {
        background: rgba(255, 255, 255, 0.5);
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 20px;
    }

    .card-header {
        border-top-left-radius: 1.5em !important;
        border-top-right-radius: 1.5em !important;
    }

    @media (max-width: 768px) {
        .header {
            height: 180px;
        }

        .col {
            padding-right: 4px;
            padding-left: 0px;
        }

        .profile-section {
            flex-direction: column;
            align-items: center;
            padding-left: 0;
            padding-top: 20px;
            margin-top: -60px;
            text-align: center;
            position: relative;
            overflow: visible;
        }

        .profile-avatar-wrapper {
            width: 120px;
            flex: 0 0 auto;
            margin-top: -40px;
        }

        .pfp {
            width: 120px;
            height: 120px;
            margin-top: 0 !important;
            margin-bottom: 0;
        }

        .username h1 {
            font-size: 1.6rem;
            text-align: center;
            margin-top: -20px !important;
        }

        .about-box {
            margin-bottom: 20px;
            padding: 15px;
        }
    }
</style>

<script>
    var coll = document.getElementsByClassName("collapsible");
    var i;

    for (i = 0; i < coll.length; i++) {
        coll[i].addEventListener("click", function() {
            this.classList.toggle("active");
            var content = this.nextElementSibling;
            if (content.style.maxHeight) {
                content.style.maxHeight = null;
            } else {
                content.style.maxHeight = content.scrollHeight + "px";
            }
        });
    }
</script>

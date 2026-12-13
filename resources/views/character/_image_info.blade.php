    {{-- Image Data --}}
    <div class="w-100">
        @if ((isset($image->content_warnings) && !Auth::check()) || (Auth::check() && Auth::user()->settings->content_warning_visibility < 2 && isset($image->content_warnings)))
            <div class="alert alert-danger text-center">
                <span class="float-right">
                    <a href="#" data-dismiss="alert" class="close">
                        <i class="fas fa-times" aria-hidden="true"></i>
                    </a>
                </span>
                <h5>
                    <i class="fa fa-exclamation-triangle mr-2"></i>Character Warnings<i class="fa fa-exclamation-triangle ml-2"></i>
                </h5>
                <div>{!! implode(', ', $image->content_warnings) !!}</div>
            </div>
        @endif
    </div>
    <div class="row no-gutters align-items-center justify-content-center mb-3" style="margin-bottom:0px; margin-top:15px;">
        <div class="col-md-3 text-center justify-content-center align-items-center mb-3 mb-md-0">
            <div class="shine-thumb-container">
                <img src="{{ $character->image->thumbnailUrl }}" class="img-thumbnail" style="max-height:270px; max-width:270px" />
            </div>
        </div>
        <div class="col-md-9">
            <div class="card" style="min-height:210px;">
                <div class="character-bio">
                    <div class="card-header">
                        <ul class="nav nav-tabs card-header-tabs">
                            <li class="nav-item">
                                <a class="nav-link active" id="infoTab" data-toggle="tab" href="#info" role="tab"><i class="fas fa-info-circle"></i> Info</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="profileTab" data-toggle="tab" href="#profile" role="tab"><i class="fas fa-star"></i> Profile</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="creditTab" data-toggle="tab" href="#genetics" role="tab"><i class="fas fa-dna"></i> Genetics</a>
                            </li>
                            @if (Auth::check() && Auth::user()->hasPower('manage_characters'))
                                <li class="nav-item">
                                    <a class="nav-link" id="settingsTab" data-toggle="tab" href="#settings-{{ $character->slug }}" role="tab"><i class="fas fa-cog"></i></a>
                                </li>
                            @endif
                        </ul>
                    </div>
                    <div class="card-body tab-content">
                        <div class="tab-pane fade show active" id="info">
                            <div class="row no-gutters">
                                <div class="col-lg-5 col-5">
                                    <h5>Species</h5>
                                </div>
                                <div class="col-lg-5 col-5">{!! $image->species_id ? $image->species->displayName : 'None' !!}</div>
                            </div>
                            @if (count($image->subtypes))
                                <div class="row no-gutters">
                                    <div class="col-lg-5 col-5">
                                        <h5>Subtype{{ count($image->subtypes) > 1 ? 's' : '' }}</h5>
                                    </div>
                                    <div class="col-lg-5 col-5">
                                        {!! $image->displaySubtypes() !!}
                                    </div>
                                </div>
                            @endif
                            @if ($image->hasTitle)
                                <div class="row no-gutters">
                                    <div class="col-lg-5 col-5">
                                        <h5>Occupation</h5>
                                    </div>
                                    <div class="col-lg-5 col-5">{!! $image->title_id ? $image->title->displayNamePartial . (isset($image->title_data) ? ' (' . nl2br(htmlentities($image->title_data['full'])) . ')' : null) : nl2br(htmlentities($image->title_data['full'])) !!}</div>
                                </div>
                            @endif
                            @if ($image->character->homeSetting)
                                <div class="row no-gutters">
                                    <div class="col-lg-5 col-5">
                                        <h5>Home</h5>
                                    </div>
                                    <div class="col-lg-5 col-5">{!! $image->character->location ? $image->character->location : 'None' !!}</div>
                                </div>
                            @endif
                            <div class="flex jc-center">
                                <div class="flex small jc-center gap-_5">
                                    <p style="text-align: center;">
                                        <strong> Uploaded: </strong> {!! pretty_date($image->created_at) !!} • <strong> Last Edited: </strong>{!! pretty_date($image->updated_at) !!}
                                    </p>
                                </div>
                            </div>
                            @if (Auth::check() && Auth::user()->hasPower('manage_characters'))
                                <div class="mt-3">
                                    <a href="#" class="btn btn-outline-info btn-sm edit-features mb-3" data-id="{{ $image->id }}"><i class="fas fa-cog"></i> Edit</a>
                                </div>
                            @endif
                        </div>
                        <div class="tab-pane fade" id="profile" style="padding-top:0px;">
                            <button class="collapsible text-center" style="padding-top:0px;">
                                <h5 style="margin-bottom: 0rem;">Show Profile ▾</h5>
                            </button>
                            <div class="content" style="background-color: #5114a200;">
                                {!! $character->profile->parsed_text !!}
                                <a class="float-left" href="{{ url('reports/new?url=') . $character->url . '/profile' }}"><i class="fas fa-exclamation-triangle" data-toggle="tooltip" title="Click here to report this character's profile."
                                        style="opacity: 50%;"></i></a>
                                @if (Auth::check() && ($character->user_id == Auth::user()->id || Auth::user()->hasPower('manage_characters')))
                                    <div class="text-right mb-2">
                                        <a href="{{ $character->url . '/profile/edit' }}" class="btn btn-outline-info btn-sm"><i class="fas fa-cog"></i> Edit Profile</a>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="tab-pane fade" id="genetics">
                            @if ($image->sex)
                                <div class="row no-gutters">
                                    <div class="col-lg-5 col-5">
                                        <h5>Biological Sex</h5>
                                    </div>
                                    <div class="col-lg-5 col-5">{!! $image->sex !!}</div>
                                </div>
                            @endif
                            @if (config('lorekeeper.character_pairing.colours'))
                                <div class="row no-gutters">
                                    <div class="col-lg-5 col-5">
                                        <h5>Coat Colors</h5>
                                        @if ($image->character->is_myo_slot)
                                            {!! add_help('These colours are created from the parents of the MYO slot. They are not editable until the MYO is created.') !!}
                                        @endif
                                        </h5>
                                    </div>
                                    <div class="col-lg-4 col-10">
                                        @if ($image->colours)
                                            <div class="{{ $image->character->is_myo_slot ? '' : 'row' }}">
                                                {!! $image->displayColours() !!}
                                                @if (Auth::check() && Auth::user()->hasPower('manage_characters') && !$image->character->is_myo_slot)
                                                    <div class="btn btn-outline-info btn-sm edit-image-colours ml-3 py-0" data-id="{{ $image->id }}">Edit</div>
                                                @endif
                                            </div>
                                        @else
                                            <div class="row">
                                                <div>No colours listed.</div>
                                                @if (Auth::check() && Auth::user()->hasPower('manage_characters') && !$image->character->is_myo_slot)
                                                    {!! Form::open(['url' => 'admin/character/image/' . $image->id . '/colours']) !!}
                                                    {!! Form::submit('Generate', ['class' => 'btn btn-outline-info btn-sm ml-3 py-0']) !!}
                                                    {!! Form::close() !!}
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                            <button class="collapsible text-center">
                                <h5 style="margin-bottom: 0rem;">Show Lineage ▾</h5>
                            </button>
                            <div class="content" style="background-color: #5114a200;">
                                @include('character._tab_lineage', ['character' => $character])
                            </div>
                        </div>
                        @if (Auth::check() && Auth::user()->hasPower('manage_characters'))
                            <div class="tab-pane fade" id="settings-{{ $character->slug }}">
                                {!! Form::open(['url' => $character->is_myo_slot ? 'admin/myo/' . $character->id . '/settings' : 'admin/character/' . $character->slug . '/settings']) !!}
                                <div class="form-group">
                                    {!! Form::checkbox('is_visible', 1, $character->is_visible, ['class' => 'form-check-input', 'data-toggle' => 'toggle']) !!}
                                    {!! Form::label('is_visible', 'Is Visible', ['class' => 'form-check-label ml-3']) !!} {!! add_help('Turn this off to hide the character. Only mods with the Manage Masterlist power (that\'s you!) can view it - the owner will also not be able to see the character\'s page.') !!}
                                </div>
                                {!! Form::close() !!}
                                {!! Form::open(['url' => 'admin/character/image/' . $image->id . '/settings']) !!}
                                <div class="form-group">
                                    {!! Form::checkbox('is_visible', 1, $image->is_visible, ['class' => 'form-check-input', 'data-toggle' => 'toggle']) !!}
                                    {!! Form::label('is_visible', 'Is Viewable', ['class' => 'form-check-label ml-3']) !!} {!! add_help('If this is turned off, the image will not be visible by anyone without the Manage Masterlist power.') !!}
                                </div>
                                <div class="form-group">
                                    {!! Form::checkbox('is_valid', 1, $image->is_valid, ['class' => 'form-check-input', 'data-toggle' => 'toggle']) !!}
                                    {!! Form::label('is_valid', 'Is Valid', ['class' => 'form-check-label ml-3']) !!} {!! add_help('If this is turned off, the image will still be visible, but displayed with a note that the image is not a valid reference.') !!}
                                </div>
                                @if (config('lorekeeper.settings.enable_character_content_warnings'))
                                    <div class="form-group">
                                        {!! Form::label('Content Warnings') !!} {!! add_help('These warnings will be displayed on the character\'s page. They are not required, but are recommended if the character contains sensitive content.') !!}
                                        {!! Form::text('content_warnings', null, ['class' => 'form-control', 'id' => 'warningList', 'data-init-value' => $image->editWarnings]) !!}
                                    </div>
                                @endif
                                <div class="text-right">
                                    {!! Form::submit('Edit', ['class' => 'btn btn-primary']) !!}
                                </div>
                                {!! Form::close() !!}
                                <div class="text-right">
                                    @if ($character->character_image_id != $image->id)
                                        <a href="#" class="btn btn-outline-info btn-sm active-image" data-id="{{ $image->id }}">Set Active</a>
                                    @endif <a href="#" class="btn btn-outline-info btn-sm reupload-image" data-id="{{ $image->id }}">Reupload Image</a> <a href="#"
                                        class="btn btn-outline-danger btn-sm delete-image" data-id="{{ $image->id }}">Delete</a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="text-center mb-2">
        <a href="{{ $character->image->canViewFull(Auth::user() ?? null) && file_exists(public_path($character->image->imageDirectory . '/' . $character->image->fullsizeFileName)) ? $character->image->fullsizeUrl : $character->image->imageUrl }}"
            data-lightbox="entry" data-title="{{ $character->fullName }}">
            <img src="{{ $character->image->canViewFull(Auth::user() ?? null) && file_exists(public_path($character->image->imageDirectory . '/' . $character->image->fullsizeFileName)) ? $character->image->fullsizeUrl : $character->image->imageUrl }}"
                class="image {{ $character->image->showContentWarnings(Auth::user() ?? null) ? 'content-warning' : '' }}" alt="{{ $character->fullName }}" style="max-height:480px" />
        </a>
        @if ($character->image->canViewFull(Auth::user() ?? null) && file_exists(public_path($character->image->imageDirectory . '/' . $character->image->fullsizeFileName)))
            <div class="text-right">You are viewing the full-size image. <a href="{{ $character->image->imageUrl }}">View watermarked image</a>?</div>
        @endif
    </div>
    @if (Auth::check() && Auth::user()->hasPower('manage_characters') && !$image->character->is_myo_slot)
        <div class="collapse" id="colour-collapse-{{ $image->id }}" style="padding-top:10px; padding-left: 55px; padding-right: 55px;">
            <div class="card">
                <div class="character-bio text-center" style="padding-left: 25px; padding-right: 25px; padding-bottom: 15px; padding-top: 5px;">
                    @include('character.admin._edit_image_colours', ['image' => $image])
                </div>
            </div>
            <hr>
        </div>
    @endif
    <div class="row no-gutters">
        <div class="col-md-3 pr-md-2 mb-3 mb-md-0">
            <div class="card h-100">
                <div class="character-bio">
                    <div class="card-body">
                        <div>
                            <h5>Traits</h5>
                        </div>
                        <div class="mb-3 image-info-box" style="max-height: 200px;">
                            @if (config('lorekeeper.extensions.traits_by_category'))
                                <div>
                                    @php
                                        $traitgroup = $image->features()->get()->groupBy('feature_category_id');
                                    @endphp
                                    @if ($image->features()->count())
                                        @foreach ($traitgroup as $key => $group)
                                            <div class="mb-2">
                                                @if ($key)
                                                    <strong>{!! $group->first()->feature->category->displayName !!}:</strong>
                                                @else
                                                    <strong>Miscellaneous:</strong>
                                                @endif
                                                @foreach ($group as $feature)
                                                    <div class="ml-md-2">{!! $feature->feature->displayName !!}
                                                        @if ($feature->data)
                                                            ({{ $feature->data }})
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle"></i> This character has no traits listed.
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div>
                                    <?php $features = $image->features()->with('feature.category')->get(); ?>
                                    @if ($features->count())
                                        @foreach ($features as $feature)
                                            <div>
                                                @if ($feature->feature->feature_category_id)
                                                    <strong>{!! $feature->feature->category->displayName !!}:</strong>
                                                @endif {!! $feature->feature->displayName !!}
                                                @if ($feature->data)
                                                    ({{ $feature->data }})
                                                @endif
                                            </div>
                                        @endforeach
                                    @else
                                        <div>No traits listed.</div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-5 px-md-2 mb-3 mb-md-0">
            <div class="card h-100">
                <div class="character-bio">
                    <div class="card-header">
                        <ul class="nav nav-tabs card-header-tabs">
                            <li class="nav-item">
                                <a class="nav-link active" id="creditTab" data-toggle="tab" href="#relations" role="tab"><i class="fas fa-heart"></i> Relationships</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="petsTab" data-toggle="tab" href="#pets" role="tab"><i class="fas fa-paw"></i> Pets</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="awardsTab" data-toggle="tab" href="#awards" role="tab"><i class="fas fa-award"></i> Awards</a>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body tab-content">
                        <div class="tab-pane fade show active" id="relations">
                            <div class="card-body" style="padding: 0;">
                                @if (count($character->links))
                                    @foreach ($character->links as $link)
                                        <div class="row justify-content-center no-gutters">
                                            @include('character._link_character', ['character' => $character])
                                            <hr>
                                            @include('character._link_character', ['character' => $link->getOtherCharacter($character->id)])
                                        </div>
                                        <div class="card mb-2">
                                            <div class="card-header py-2">
                                                <h6 class="text-center text-uppercase mb-0" style="font-size: 85%;"><b>Relationship Status: {!! $link->type !!}</b></h6>
                                            </div>
                                        </div>
                                    @break
                                @endforeach
                                <div class="text-right">
                                    <a href="{{ $character->url . '/links' }}" class="btn btn-outline-info btn-sm">View All</a>
                                </div>
                            @else
                                <div class="alert alert-info text-center">
                                    <i class="fas fa-info-circle"></i> This character has no relationships.
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pets">
                        <div class="mb-1">
                            <div class="row justify-content-center text-center no-gutters">
                                @php
                                    $pets = $image->character->pets()->orderBy('sort', 'DESC')->limit(config('lorekeeper.pets.display_pet_count'))->get();
                                @endphp
                                @forelse ($pets as $pet)
                                    @if (config('lorekeeper.pets.pet_bonding_enabled'))
                                        @include('character._pet_bonding_info', ['pet' => $pet])
                                    @else
                                        <div class="mx-2 mb-2">
                                            <img src="{{ $pet->pet->image($pet->id) }}" style="max-width: 75px;" />
                                            <br>
                                            <span class="text-light badge badge-dark" style="font-size:95%;">{!! $pet->pet_name !!}</span>
                                        </div>
                                    @endif
                                @empty
                                    <div class="alert alert-info w-100">
                                        <i class="fas fa-info-circle"></i> This character has no pets.
                                    </div>
                                @endforelse
                            </div>
                            @if ($pets->count() > 0)
                                <div class="text-right mt-2">
                                    <a href="{{ $character->url . '/pets' }}" class="btn btn-outline-info btn-sm">View All</a>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="tab-pane fade" id="awards">
                        @if ($image->character->awards()->count() > 0)
                            <div class="mb-1">
                                @include('widgets._awardcase_feature', ['target' => $image->character, 'count' => Config::get('lorekeeper.extensions.awards.character_featured'), 'float' => true])
                            </div>
                            <div class="text-right">
                                <a href="{{ $character->url . '/awardcase' }}" class="btn btn-outline-info btn-sm">View All</a>
                            </div>
                        @else
                            <div class="alert alert-info justify-content-center text-center">
                                <i class="fas fa-info-circle"></i> This character has no awards.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 pl-md-2">
        <div class="card h-100" style="min-height:365px;">
            <div class="character-bio">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs">
                        <li class="nav-item">
                            <a class="nav-link active" id="statsTab" data-toggle="tab" href="#stats" role="tab"><i class="fas fa-bars"></i> Stats</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="creditTab" data-toggle="tab" href="#credit" role="tab"><i class="fas fa-list"></i> Credits</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="notesTab" data-toggle="tab" href="#notes" role="tab"><i class="fas fa-clipboard"></i> Notes</a>
                        </li>
                    </ul>
                </div>
                <div class="card-body tab-content">
                    <div class="tab-pane fade show active" id="stats">
                        @include('character._tab_stats', ['character' => $character])
                    </div>
                    <div class="tab-pane fade" id="notes">
                        @if ($image->parsed_description)
                            <div class="parsed-text imagenoteseditingparse">{!! $image->parsed_description !!}</div>
                        @else
                            <div class="imagenoteseditingparse">No additional notes given.</div>
                        @endif
                        @if (Auth::check() && Auth::user()->hasPower('manage_characters'))
                            <div class="mt-3">
                                <a href="#" class="btn btn-outline-info btn-sm edit-notes" data-id="{{ $image->id }}"><i class="fas fa-cog"></i> Edit</a>
                            </div>
                        @endif
                    </div>
                    <div class="tab-pane fade" id="credit">
                        <div class="row no-gutters mb-1">
                            <div class="col-lg-5 col-5">
                                <h5>Design</h5>
                            </div>
                            <div class="col-lg-7 col-7">
                                @foreach ($image->designers as $designer)
                                    {!! $designer->displayLink() !!}
                                @endforeach
                            </div>
                        </div>
                        <div class="row no-gutters mb-2">
                            <div class="col-lg-5 col-5">
                                <h5>Art</h5>
                            </div>
                            <div class="col-lg-7 col-7">
                                @foreach ($image->artists as $artist)
                                    {!! $artist->displayLink() !!}
                                @endforeach
                            </div>
                        </div>
                        <div class="row no-gutters">
                            <div class="col-lg-5 col-5">
                                <h5>Original Design:</h5>
                            </div>
                        </div>
                        <div class="text-center">
                            @php $character->images()->whereHas('artists')->get()->sortBy('id')->first() @endphp
                            <a href="{{ $character->image->canViewFull(Auth::check() ? Auth::user() : null) && file_exists(public_path($character->image->imageDirectory . '/' . $character->image->fullsizeFileName)) ? $character->image->fullsizeUrl : $character->image->imageUrl }}"
                                class="image" alt="{{ $character->fullName }}" data-lightbox="entry" data-title="{{ $character->fullName }}">
                                <img src="{{ $character->image->canViewFull(Auth::check() ? Auth::user() : null) && file_exists(public_path($character->image->imageDirectory . '/' . $character->image->fullsizeFileName)) ? $character->image->fullsizeUrl : $character->image->imageUrl }}"
                                    class="image {{ $character->image->showContentWarnings(Auth::user() ?? null) ? 'content-warning' : '' }}" alt="{{ $character->fullName }}" style="max-height:190px;" />
                            </a>
                        </div>
                        <div class="row no-gutters mb-1">
                            <div class="col-lg-5 col-5">
                                <h5>Art by:</h5>
                            </div>
                            <div class="col-lg-7 col-7">
                                @foreach ($image->artists as $artist)
                                    <div>{!! $artist->displayLink() !!}</div>
                                @endforeach
                            </div>
                        </div>
                        @if (Auth::check() && Auth::user()->hasPower('manage_characters'))
                            <div class="mt-3">
                                <a href="#" class="btn btn-outline-info btn-sm edit-credits" data-id="{{ $image->id }}"><i class="fas fa-cog"></i> Edit</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('widgets._character_warning_js')

@section('scripts')
    @parent
    @include('character._image_js', ['character' => $character])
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
@endsection

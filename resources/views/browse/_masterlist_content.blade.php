<div>
    </form>
    {!! Form::open(['method' => 'GET']) !!}
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="mb-3"><i class="fas fa-search text-green mr-2"></i>Quick Search</h5>
            <div class="row">
                <div class="col-md-4 mb-3">
                    {!! Form::label('name', 'Character Name/Code: ', ['class' => 'mr-2']) !!}
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-tag"></i></span>
                        </div>
                        {!! Form::text('name', Request::get('name'), ['class' => 'form-control', 'placeholder' => 'Name']) !!}
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    Rarity:
                    <div class="input-group" style="padding-top:8px;">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-gem"></i></span>
                        </div>
                        {!! Form::select('rarity_id', $rarities, Request::get('rarity_id'), ['class' => 'form-control mr-2']) !!}
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    Species:
                    <div class="input-group" style="padding-top:8px;">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-paw"></i></span>
                        </div>
                        {!! Form::select('species_id', $specieses, Request::get('species_id'), ['class' => 'form-control']) !!}
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center">
                <button type="button" class="btn btn-sm btn-outline-info" data-toggle="collapse" data-target="#advancedSearch">
                    <i class="fas fa-sliders-h mr-2"></i>Advanced Search Options
                    <i class="fas fa-chevron-down ml-1"></i>
                </button>
                <div>
                    <div class="btn-group">
                        <button type="button" class="btn btn-secondary active grid-view-button" data-toggle="tooltip" title="Grid View" alt="Grid View"><i class="fas fa-th"></i></button>
                        <button type="button" class="btn btn-secondary list-view-button" data-toggle="tooltip" title="List View" alt="List View"><i class="fas fa-bars"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card mb-3 collapse" id="advancedSearch">
        <div class="card-body masterlist-advanced-search">
            <h5 class="mb-0"><i class="fas fa-list text-green mr-2"></i>Advanced Search Options</h5>
            <br>
            @if (!$isMyo)
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Form::label('character_category_id', 'Category: ') !!}
                            {!! Form::select('character_category_id', $categories, Request::get('character_category_id'), ['class' => 'form-control']) !!}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="masterlist-search-field">
                            {!! Form::label('title_id', 'Title: ') !!}
                            {!! Form::select('title_id', $titles, Request::get('title_id'), ['class' => 'form-control', 'id' => 'customTitle']) !!}
                        </div>
                        <div class="masterlist-search-field" id="customTitleOptions">
                            {!! Form::label('title_data', 'Custom Title: ') !!}
                            {!! Form::text('title_data', Request::get('title_data'), ['class' => 'form-control']) !!}
                        </div>
                    </div>
                </div>
            @endif
            <h5 class="font-weight-bold mb-3"><i class="fas fa-users mr-2"></i>Credits</h5>
            <div class="row">
                <div class="col-md-4">
                    <div class="masterlist-search-field">
                        {!! Form::label('owner', 'Owner Username: ') !!}
                        {!! Form::select('owner', $userOptions, Request::get('owner'), ['class' => 'form-control mr-2 userselectize', 'style' => 'width: 250px', 'placeholder' => 'Select a User']) !!}
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="masterlist-search-field">
                        {!! Form::label('artist', 'Artist: ') !!}
                        {!! Form::select('artist', $userOptions, Request::get('artist'), ['class' => 'form-control mr-2 userselectize', 'style' => 'width: 250px', 'placeholder' => 'Select a User']) !!}
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="masterlist-search-field">
                        {!! Form::label('designer', 'Designer: ') !!}
                        {!! Form::select('designer', $userOptions, Request::get('designer'), ['class' => 'form-control mr-2 userselectize', 'style' => 'width: 250px', 'placeholder' => 'Select a User']) !!}
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="masterlist-search-field">
                        {!! Form::label('owner_url', 'Owner URL / Username: ') !!} {!! add_help('Example: https://deviantart.com/username OR username') !!}
                        {!! Form::text('owner_url', Request::get('owner_url'), ['class' => 'form-control mr-2', 'style' => 'width: 250px', 'placeholder' => 'Type a Username']) !!}
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="masterlist-search-field">
                        {!! Form::label('artist_url', 'Artist URL / Username: ') !!} {!! add_help('Example: https://deviantart.com/username OR username') !!}
                        {!! Form::text('artist_url', Request::get('artist_url'), ['class' => 'form-control mr-2', 'style' => 'width: 250px', 'placeholder' => 'Type a Username']) !!}
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="masterlist-search-field">
                        {!! Form::label('designer_url', 'Designer URL / Username: ') !!} {!! add_help('Example: https://deviantart.com/username OR username') !!}
                        {!! Form::text('designer_url', Request::get('designer_url'), ['class' => 'form-control mr-2', 'style' => 'width: 250px', 'placeholder' => 'Type a Username']) !!}
                    </div>
                </div>
            </div>
            <h5 class="font-weight-bold mb-3"><i class="fas fa-dollar-sign mr-2"></i>Sale Value &amp; Permissions</h5>
            <div class="row">
                <div class="col-md-4">
                    <div class="masterlist-search-field">
                        {!! Form::label('sale_value_min', 'Resale Minimum ($): ') !!}
                        {!! Form::text('sale_value_min', Request::get('sale_value_min'), ['class' => 'form-control mr-2', 'style' => 'width: 250px']) !!}
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="masterlist-search-field">
                        {!! Form::label('sale_value_max', 'Resale Maximum ($): ') !!}
                        {!! Form::text('sale_value_max', Request::get('sale_value_max'), ['class' => 'form-control mr-2', 'style' => 'width: 250px']) !!}
                    </div>
                </div>
                @if (!$isMyo)
                    <div class="col-md-4">
                        <div class="masterlist-search-field">
                            {!! Form::label('is_gift_art_allowed', 'Gift Art Status: ') !!}
                            {!! Form::select('is_gift_art_allowed', [0 => 'Any', 2 => 'Ask First', 1 => 'Yes', 3 => 'Yes OR Ask First'], Request::get('is_gift_art_allowed'), ['class' => 'form-control', 'style' => 'width: 250px']) !!}
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="masterlist-search-field">
                            {!! Form::label('is_gift_writing_allowed', 'Gift Writing Status: ') !!}
                            {!! Form::select('is_gift_writing_allowed', [0 => 'Any', 2 => 'Ask First', 1 => 'Yes', 3 => 'Yes OR Ask First'], Request::get('is_gift_writing_allowed'), ['class' => 'form-control', 'style' => 'width: 250px']) !!}
                        </div>
                    </div>
                @endif
            </div>
            {{-- Setting the width and height on the toggles as they don't seem to calculate correctly if the div is collapsed. --}}
            <div class="masterlist-search-field">
                {!! Form::checkbox('is_trading', 1, Request::get('is_trading'), ['class' => 'form-check-input', 'data-toggle' => 'toggle', 'data-on' => 'Open For Trade', 'data-off' => 'Any Trading Status', 'data-width' => '200', 'data-height' => '46']) !!}
            </div>
            <div class="masterlist-search-field">
                {!! Form::checkbox('is_sellable', 1, Request::get('is_sellable'), ['class' => 'form-check-input', 'data-toggle' => 'toggle', 'data-on' => 'Can Be Sold', 'data-off' => 'Any Sellable Status', 'data-width' => '204', 'data-height' => '46']) !!}
            </div>
            <div class="masterlist-search-field">
                {!! Form::checkbox('is_tradeable', 1, Request::get('is_tradeable'), ['class' => 'form-check-input', 'data-toggle' => 'toggle', 'data-on' => 'Can Be Traded', 'data-off' => 'Any Tradeable Status', 'data-width' => '220', 'data-height' => '46']) !!}
            </div>
            <div class="masterlist-search-field">
                {!! Form::checkbox('is_giftable', 1, Request::get('is_giftable'), ['class' => 'form-check-input', 'data-toggle' => 'toggle', 'data-on' => 'Can Be Gifted', 'data-off' => 'Any Giftable Status', 'data-width' => '202', 'data-height' => '46']) !!}
            </div>
            <div class="form-group">
                <h5><i class="fas fa-star mr-2"></i>{!! Form::label('Has Traits: ') !!} {!! add_help('This will narrow the search to characters that have ALL of the selected traits at the same time.') !!}</h5>
                {!! Form::select('feature_ids[]', $features, Request::get('feature_ids'), ['class' => 'form-control feature-select', 'placeholder' => 'Select Traits', 'multiple']) !!}
            </div>
            @if (!$isMyo)
                <div class="row">
                    <div class="col-md-6 form-group">
                        {!! Form::label('Exclude Selected Tags: ') !!} {!! add_help('This will exclude characters that have ANY of the selected tags.') !!}
                        {!! Form::select('excluded_tags[]', ['all' => 'Exclude All'] + $contentWarnings, Request::get('excluded_tags'), ['class' => 'form-control feature-select userselectize', 'placeholder' => 'Select Tags', 'multiple']) !!}
                    </div>
                    <div class="col-md-6 form-group">
                        {!! Form::label('Include Selected Tags: ') !!} {!! add_help('This will include characters that have ANY of the selected tags.') !!}
                        {!! Form::select('included_tags[]', ['all' => 'Include All'] + $contentWarnings, Request::get('included_tags'), ['class' => 'form-control feature-select userselectize', 'placeholder' => 'Select Tags', 'multiple']) !!}
                    </div>
                </div>
            @endif
            <div class="form-group">
                {!! Form::checkbox('search_images', 1, Request::get('search_images'), ['class' => 'form-check-input', 'data-toggle' => 'toggle']) !!}
                {!! Form::label('search_images', 'Include all character images in search', ['class' => 'form-check-label ml-3']) !!} {!! add_help(
                    'Each character can have multiple images for each updated version of the character, which captures the traits on that character at that point in time. By default the search will only search on the most up-to-date image, but this option will retrieve characters that match the criteria on older images - you may get results that are outdated.',
                ) !!}
            </div>
        </div>
    </div>
</div>
<div class="card mb-4">
    <div class="card-body py-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div class="form-inline mb-2 mb-md-0">
                {!! Form::label('sort', 'Sort: ', ['class' => 'mr-2']) !!}
                @if (!$isMyo)
                    {!! Form::select(
                        'sort',
                        ['number_desc' => 'Number Descending', 'number_asc' => 'Number Ascending', 'id_desc' => 'Newest First', 'id_asc' => 'Oldest First', 'sale_value_desc' => 'Highest Sale Value', 'sale_value_asc' => 'Lowest Sale Value'],
                        Request::get('sort'),
                        ['class' => 'form-control'],
                    ) !!}
                @else
                    {!! Form::select('sort', ['id_desc' => 'Newest First', 'id_asc' => 'Oldest First', 'sale_value_desc' => 'Highest Sale Value', 'sale_value_asc' => 'Lowest Sale Value'], Request::get('sort'), ['class' => 'form-control']) !!}
                @endif
            </div>
            {!! Form::submit('Search', ['class' => 'btn btn-primary']) !!}
        </div>
    </div>
    {!! Form::close() !!}
</div>
{!! $characters->render() !!}
<div id="gridView" class="hide">
    @foreach ($characters->chunk(4) as $chunk)
        <div class="row justify-content-center">
            @foreach ($chunk as $character)
                <div class="col-md-3 col-6 text-center mb-3">
                    <div class="shine-thumb-container">
                        <a href="{{ $character->url }}">
                            <img src="{{ $character->image->thumbnailUrl }}" class="img-thumbnail {{ $character->image->showContentWarnings(Auth::user() ?? null) ? 'content-warning' : '' }}" alt="Thumbnail for {{ $character->fullName }}" />
                        </a>
                    </div>
                    <div class="mt-1">
                        <a href="{{ $character->url }}" class="h5 mb-0">
                            @if (!$character->is_visible)
                                <i class="fas fa-eye-slash"></i>
                            @endif {!! $character->warnings !!} {{ Illuminate\Support\Str::limit($character->fullName, 20, $end = '...') }}
                        </a>
                    </div>
                    {!! config('lorekeeper.extensions.badges_on_user_character_page') ? $character->miniBadge : '' !!}
                    <div class="small">
                        {!! $character->image->species_id ? $character->image->species->displayName : 'No Species' !!} ・ {!! $character->image->rarity_id ? $character->image->rarity->displayName : 'No Rarity' !!} ・ {!! $character->displayOwner !!}
                        @if (count($character->image->content_warnings ?? []) && (!Auth::check() || (Auth::check() && Auth::user()->settings->content_warning_visibility < 2)))
                            <p class="mb-0"><span class="text-danger mr-1"><strong>Character Warning:</strong></span> {{ implode(', ', $character->image->content_warnings) }}</p>
                        @endif
                        @if ($character->profile->pronouns)
                            ・ ({!! $character->profile->pronouns !!})
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endforeach
</div>
<div id="listView" class="hide">
    <table class="table table-sm">
        <thead>
            <tr>
                <th>Owner</th>
                <th>Name</th>
                <th>Rarity</th>
                <th>Species</th>
                @if (Settings::get('character_title_display'))
                    <th>Occupation</th>
                @endif
                @if (config('lorekeeper.extensions.character_theme.show_on_masterlist'))
                    <th>{{ ucfirst(__('character_theme.theme')) }}</th>
                @endif
                <th>Created</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($characters as $character)
                <tr>
                    <td>{!! $character->displayOwner !!}</td>
                    <td>
                        @if (!$character->is_visible)
                            <i class="fas fa-eye-slash"></i>
                        @endif {!! $character->displayName !!}
                    </td>
                    <td>{!! $character->image->rarity_id ? $character->image->rarity->displayName : 'None' !!}</td>
                    <td>{!! $character->image->species_id ? $character->image->species->displayName : 'None' !!}</td>
                    <td>{!! format_date($character->created_at) !!}</td>
                    @if (Settings::get('character_title_display'))
                        <td>{!! $character->image->hasTitle
                            ? ($character->image->title_id
                                ? $character->image->title->displayNameShort
                                : (isset($character->image->title_data['short'])
                                    ? nl2br(htmlentities($character->image->title_data['short']))
                                    : nl2br(htmlentities($character->image->title_data['full']))))
                            : 'None' !!}</td>
                    @endif
                    @if (config('lorekeeper.extensions.character_theme.show_on_masterlist'))
                        <td>{!! $character->image->theme ? $character->image->theme : '---' !!}</td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
{!! $characters->render() !!}

<div class="text-center mt-4 small text-muted">{{ $characters->total() }} result{{ $characters->total() == 1 ? '' : 's' }} found.</div>

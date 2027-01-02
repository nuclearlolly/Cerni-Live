@extends('character.layout', ['isMyo' => $character->is_myo_slot])

@section('profile-title')
    Editing {{ $character->fullName }}'s Profile
@endsection

@section('profile-content')
    @if ($character->is_myo_slot)
        {!! breadcrumbs(['MYO Slot Masterlist' => 'myos', $character->fullName => $character->url, 'Editing Profile' => $character->url . '/profile/edit']) !!}
    @else
        {!! breadcrumbs([
            $character->category->masterlist_sub_id ? $character->category->sublist->name . ' Masterlist' : 'Character masterlist' => $character->category->masterlist_sub_id ? 'sublist/' . $character->category->sublist->key : 'masterlist',
            $character->fullName => $character->url,
            'Editing Profile' => $character->url . '/profile/edit',
        ]) !!}
    @endif

    @include('character._header', ['character' => $character])

    @if ($character->user_id != Auth::user()->id)
        <div class="alert alert-warning">
            You are editing this character as a staff member.
        </div>
    @endif

    {!! Form::open(['url' => $character->url . '/profile/edit']) !!}
    @if (!$character->is_myo_slot)
        <div class="form-group">
            {!! Form::label('name', 'Name') !!}
            {!! Form::text('name', $character->name, ['class' => 'form-control']) !!}
        </div>
        <div class="form-group">
            {!! Form::label('pronouns', 'Pronouns') !!}
            {!! Form::text('pronouns', $character->profile->pronouns, ['class' => 'form-control']) !!}
        </div>
        @if ($character->image)
            @php
                $nextChange = $character->next_sex_change;
                $sexLocked = !Auth::user()->hasPower('manage_characters') && $nextChange && $nextChange->isFuture();
            @endphp
            <div class="form-group">
                {!! Form::label('sex', 'Sex') !!}
                {!! Form::select('sex', ($character->image->sex ? [] : ['' => 'Not set']) + ['Female' => 'Female', 'Male' => 'Male'], $character->image->sex, ['class' => 'form-control'] + ($sexLocked ? ['disabled' => 'disabled'] : [])) !!}
                <small class="text-muted">
                    @if ($sexLocked)
                        You can change this again on {{ $nextChange->format('d M Y, H:i') }}.
                    @else
                        This can be changed once a month.
                    @endif
                </small>
            </div>
            <div class="form-group">
                {!! Form::label('occupation', 'Occupation') !!}
                {!! Form::text('occupation', $character->image->title_data['full'] ?? null, ['class' => 'form-control', 'maxlength' => 100]) !!}
            </div>
        @endif
        @if (config('lorekeeper.extensions.character_TH_profile_link'))
            <div class="form-group">
                {!! Form::label('link', 'Profile Link') !!}
                {!! Form::text('link', $character->profile->link, ['class' => 'form-control']) !!}
            </div>
        @endif
    @endif

    @if (!$character->is_myo_slot && ($char_enabled == 2 || (Auth::user()->isStaff && $char_enabled == 3)))
        @if (Auth::user()->isStaff && $char_enabled == 3)
            <div class="alert alert-warning">You can edit this because you are a staff member. Normal users cannot edit their character locations freely.</div>
        @endif
        <div class="form-group row">
            <label class="col-md-1 col-form-label">Location</label>
            <div class="col-md">
                {!! Form::select('location', [0 => 'Choose a Location'] + $locations, isset($character->home_id) ? $character->home_id : 0, ['class' => 'form-control selectize']) !!}
            </div>
        </div>
    @endif

    <div class="form-group">
        {!! Form::label('text', 'Profile Content') !!}
        {!! Form::textarea('text', $character->profile->text, ['class' => 'wysiwyg form-control']) !!}
    </div>

    @if ($character->user_id == Auth::user()->id)
        @if (!$character->is_myo_slot)
            <div class="row">
                <div class="col-md form-group">
                    {!! Form::label('is_gift_art_allowed', 'Allow Gift Art', ['class' => 'form-check-label mb-3']) !!} {!! add_help('This will place the character on the list of characters that can be drawn for gift art. This does not have any other functionality, but allow users looking for characters to draw to find your character easily.') !!}
                    {!! Form::select('is_gift_art_allowed', [0 => 'No', 1 => 'Yes', 2 => 'Ask First'], $character->is_gift_art_allowed, ['class' => 'form-control user-select']) !!}
                </div>
                <div class="col-md form-group">
                    {!! Form::label('is_gift_writing_allowed', 'Allow Gift Writing', ['class' => 'form-check-label mb-3']) !!} {!! add_help(
                        'This will place the character on the list of characters that can be written about for gift writing. This does not have any other functionality, but allow users looking for characters to write about to find your character easily.',
                    ) !!}
                    {!! Form::select('is_gift_writing_allowed', [0 => 'No', 1 => 'Yes', 2 => 'Ask First'], $character->is_gift_writing_allowed, ['class' => 'form-control user-select']) !!}
                </div>
            </div>
            <div class="col-md form-group">
                {!! Form::label('is_links_open', 'Allow Link Requests?', ['class' => 'form-check-label mb-3']) !!} {!! add_help('This will allow users to request links with your character.') !!}
                {!! Form::checkbox('is_links_open', 1, $character->is_links_open, ['class' => 'form-check-input', 'data-toggle' => 'toggle']) !!}
            </div>
        @endif
        <div class="form-group">
            {!! Form::label('comment_override', 'Comment Override', ['class' => 'form-check-label mb-3']) !!} {!! add_help('Use this dropdown to override your comment settings for this individual character. To enable/disable comments on all characters, go to your user settings.') !!}
            {!! Form::select('comment_override', [0 => 'None', 1 => 'Enable comments on this character', 2 => 'Disable comments on this character'], $character->comment_override, ['class' => 'form-control user-select']) !!}
        </div>
        @if ($character->is_tradeable || $character->is_sellable)
            <div class="form-group disabled">
                {!! Form::checkbox('is_trading', 1, $character->is_trading, ['class' => 'form-check-input', 'data-toggle' => 'toggle']) !!}
                {!! Form::label('is_trading', 'Up For Trade', ['class' => 'form-check-label ml-3']) !!} {!! add_help('This will place the character on the list of characters that are currently up for trade. This does not have any other functionality, but allow users looking for trades to find your character easily.') !!}
            </div>
        @else
            <div class="alert alert-secondary">Cannot be set to "Up for Trade" as character cannot be traded or sold.</div>
        @endif
    @endif
    @if ($character->user_id != Auth::user()->id)
        <div class="form-group">
            {!! Form::checkbox('alert_user', 1, true, ['class' => 'form-check-input', 'data-toggle' => 'toggle', 'data-onstyle' => 'danger']) !!}
            {!! Form::label('alert_user', 'Notify User', ['class' => 'form-check-label ml-3']) !!} {!! add_help('This will send a notification to the user that their character profile has been edited. A notification will not be sent if the character is not visible.') !!}
        </div>
    @endif
    <div class="text-right">
        {!! Form::submit('Edit Profile', ['class' => 'btn btn-primary']) !!}
    </div>
    {!! Form::close() !!}

@endsection

@section('scripts')
    @parent
    @include('js._tinymce_wysiwyg')
@endsection

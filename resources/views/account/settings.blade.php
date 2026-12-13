
@extends('account.layout')

@section('account-title')
    Settings
@endsection

@section('account-content')
    {!! breadcrumbs(['My Account' => Auth::user()->url, 'Settings' => 'account/settings']) !!}

    <h1><img class="img-fluid" style="max-width:40px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716169_vhqVbYs0ZYhd3Fk.webp"> Settings</h1>

    {{-- AVATAR --}}
    <div class="card p-3 mb-2">
        <h3>Avatar</h3>
        @if (Auth::user()->isStaff)
            <div class="alert alert-info">For admins - note that .GIF avatars leave a tmp file in the directory (e.g php2471.tmp). There is an automatic schedule to delete these files.</div>
        @endif
        <div class="alert alert-info">
            Allowed avatar image types: jpeg, jpg, gif, png, webp. Max upload size is 1 MB.
        </div>
        {!! Form::open(['url' => 'account/avatar', 'files' => true]) !!}
        <div class="card mb-3 hide" id="avatarCrop">
            <div class="card-body">
                <img src="#" id="cropper" class="hide" alt="" />
                {!! Form::hidden('x0', null, ['id' => 'cropX0']) !!}
                {!! Form::hidden('x1', null, ['id' => 'cropX1']) !!}
                {!! Form::hidden('y0', null, ['id' => 'cropY0']) !!}
                {!! Form::hidden('y1', null, ['id' => 'cropY1']) !!}
            </div>
            <div class="alert alert-info mx-3">
                <b>Note:</b> Cropping does not work on gifs.
            </div>
        </div>
        <div class="custom-file mb-1">
            {!! Form::label('avatar', 'Update Profile Image', ['class' => 'custom-file-label']) !!}
            {!! Form::file('avatar', ['class' => 'custom-file-input', 'id' => 'avatar']) !!}
        </div>
        <div class="text-right">
            {!! Form::submit('Edit', ['class' => 'btn btn-primary']) !!}
        </div>
        {!! Form::close() !!}
    </div>

    {{-- PROFILE HEADER IMAGE --}}
    <div class="card p-3 mb-2">
        <h3>Profile Header Image</h3>
        <div class="alert alert-info">
            Allowed header image types: jpeg, jpg, gif, png, webp. Max upload size is 1 MB.
        </div>
        {!! Form::open(['url' => 'account/profile_img', 'files' => true]) !!}
        <div class="form-group row">
            {!! Form::label('profile_img', 'Update', ['class' => 'col-md-2 col-form-label']) !!}
            <div class="col-md-10">
                {!! Form::file('profile_img', ['class' => 'form-control']) !!}
            </div>
        </div>
        <div class="text-right">
            {!! Form::submit('Edit', ['class' => 'btn btn-primary']) !!}
        </div>
        {!! Form::close() !!}
    </div>

    {{-- STATUS MESSAGE --}}
    <div class="card p-3 mb-2">
        <h3>Status Message</h3>
        <p>
            This message will be displayed on your profile if set. Should be kept short at a maximum of about 255 characters, does not support html. You can optionally indicate when you would like your status message to automatically clear (Minimum of one hour ahead). If you would
            like your status message to stay indefinitely, leave the 'Clear Status On' field blank.
        </p>
        <p>
            @if (isset(Auth::user()->profile->status_set_on))
                Your status was last edited {!! pretty_date(Auth::user()->profile->status_set_on) !!}.
            @else
                You haven't edited your status message yet.
            @endif
            @if (isset(Auth::user()->profile->clear_status_on))
                Your status is set to clear on {!! format_date(Auth::user()->profile->clear_status_on) !!}.
            @endif
        </p>
        {!! Form::open(['url' => 'account/status']) !!}
        <div class="form-group">
            {!! Form::label('status_message', 'Status Message') !!}
            {!! Form::text('status_message', Auth::user()->profile->status_message, ['class' => 'form-control']) !!}
        </div>
        <div class="form-group row">
            <label class="col-md-2 col-form-label">Clear Status On (Optional)</label>
            <div class="col-md-10">
                <div class="input-group">
                    {!! Form::text('clear_status_on', Auth::user()->profile->clear_status_on, ['class' => 'form-control datepicker']) !!}
                </div>
            </div>
        </div>
        <div class="text-right">
            {!! Form::submit('Edit', ['class' => 'btn btn-primary']) !!}
        </div>
        {!! Form::close() !!}
    </div>

    {{-- PROFILE --}}
    <div class="card p-3 mb-2">
        <h3>Profile</h3>
        {!! Form::open(['url' => 'account/profile']) !!}
        <div class="form-group">
            {!! Form::label('pronouns', 'Preferred Pronouns') !!} {!! add_help('Your preferred pronouns will be displayed in various places across the site. This field can be changed or removed at anytime.') !!}
            {!! Form::text('pronouns', Auth::user()->profile->pronouns, ['class' => 'form-control']) !!}
        </div>
        <div class="form-group">
            {!! Form::label('text', 'Profile Text') !!}
            {!! Form::textarea('text', Auth::user()->profile->text, ['class' => 'form-control wysiwyg']) !!}
        </div>
        <div class="text-right">
            {!! Form::submit('Edit', ['class' => 'btn btn-primary']) !!}
        </div>
        {!! Form::close() !!}
    </div>

    {{-- STAFF PROFILE --}}
    @if (Auth::user()->isStaff)
        @include('widgets._staff_profile_form', ['user' => Auth::user(), 'adminView' => 0])
    @endif

    {{-- BORDER --}}
    <div class="card p-3 mb-2">
        <h3>Border</h3>
        <p>Change your onsite border.</p>
        <p>Standard borders behave as normal. Variants may be different colors or even border styles than the main border. If your chosen main border has a "layer" associated with it, you can layer that image with one of its variant's borders.</p>
        <p>Variants supersede standard borders, and layers supersede variants.</p>

        {!! Form::open(['url' => 'account/border']) !!}
        <div class="row">
            <div class="col-md-6 form-group">
                {!! Form::label('Border') !!}
                {!! Form::select('border', $borders ?? [], Auth::user()->border_id, ['class' => 'form-control', 'id' => 'border']) !!}
            </div>
            <div class="col-md-6 form-group">
                {!! Form::label('Border Variant') !!}
                {!! Form::select('border_variant_id', $border_variants ?? [], Auth::user()->border_variant_id, ['class' => 'form-control', 'id' => 'bordervariant']) !!}
            </div>
        </div>

        <div id="layers"></div>

        <h4>Border Style</h4>
        <h5>Flip</h5>
        <p>Flip this border (horizontally.)</p>

        <div class="row">
            <div class="col-md-6 form-group">
                {!! Form::checkbox('border_flip', 1, Auth::user()->settings->border_settings['border_flip'] ?? 0, ['class' => 'form-check-input', 'data-toggle' => 'toggle']) !!}
                {!! Form::label('border_flip', 'Flip Border', ['class' => 'form-check-label ml-3']) !!}
            </div>
        </div>

        <div class="text-right">
            {!! Form::submit('Edit', ['class' => 'btn btn-primary']) !!}
        </div>
        {!! Form::close() !!}

        <h3 class="text-center">Your Borders</h3>
        <div class="card p-3 mb-2 image-info-box">

            @if (isset($default) && $default->count())
                <h4 class="mb-0">Default</h4>
                <hr class="mt-0">
                <div class="row">
                    @foreach ($default as $border)
                        <div class="col-md-3 col-6 text-center">
                            <div class="shop-image">
                                {!! $border->preview() !!}
                            </div>
                            <div class="shop-name mt-1 text-center">
                                <h5>{!! $border->displayName !!}</h5>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            @if (Auth::user()->borders && Auth::user()->borders->count())
                <h4 class="mb-0">Unlocked</h4>
                <hr class="mt-0">
                <div class="row">
                    @foreach (Auth::user()->borders as $border)
                        <div class="col-md-3 col-6 text-center">
                            <div class="shop-image">
                                {!! $border->preview() !!}
                            </div>
                            <div class="shop-name mt-1 text-center">
                                <h5>{!! $border->displayName !!}</h5>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            @if (Auth::user()->isStaff && isset($admin) && $admin->count())
                <h4 class="mb-0">Staff-Only</h4>
                <hr class="mt-0">
                <small>You can see these as a member of staff</small>
                <div class="row">
                    @foreach ($admin as $border)
                        <div class="col-md-3 col-6 text-center">
                            <div class="shop-image">
                                {!! $border->preview() !!}
                            </div>
                            <div class="shop-name mt-1 text-center">
                                <h5>{!! $border->displayName !!}</h5>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
        <div class="text-right mb-4">
            <a href="{{ url(Auth::user()->url . '/border-logs') }}">View logs...</a>
        </div>
    </div>

    {{-- THEME --}}
    <div class="card p-3 mb-2">
        <h3>Theme</h3>
        <p>Change the way the site looks for you!</p>
        {!! Form::open(['url' => 'account/theme']) !!}
        <div class="form-group row">
            <label class="col-md-3 col-form-label">Base Theme</label>
            <div class="col-md-9">
                {!! Form::select(
                    'theme',
                    $themeOptions ?? [],
                    Auth::user()->theme_id ?? 0,
                    ['class' => 'form-control']
                ) !!}
            </div>
        </div>
        <div class="form-group row">
            <label class="col-md-3 col-form-label">Decorator Theme</label>
            <div class="col-md-9">
                {!! Form::select(
                    'decorator_theme',
                    $decoratorThemes ?? [],
                    Auth::user()->decorator_theme_id ?? null,
                    ['class' => 'form-control']
                ) !!}
            </div>
        </div>
        <div class="text-right">
            {!! Form::submit('Edit', ['class' => 'btn btn-primary']) !!}
        </div>
        {!! Form::close() !!}
    </div>

    {{-- BIRTHDAY PUBLICITY --}}
    <div class="card p-3 mb-2">
        <h3>Birthday Publicity</h3>
        {!! Form::open(['url' => 'account/dob']) !!}
        <div class="form-group row">
            <label class="col-md-2 col-form-label">Setting</label>
            <div class="col-md-10">
                {!! Form::select(
                    'birthday_setting',
                    [
                        '0' => '0: No one can see your birthday.',
                        '1' => '1: Members can see your day and month.',
                        '2' => '2: Anyone can see your day and month.',
                        '3' => '3: Full date public.'
                    ],
                    Auth::user()->settings->birthday_setting,
                    ['class' => 'form-control']
                ) !!}
            </div>
        </div>
        <div class="text-right">
            {!! Form::submit('Edit', ['class' => 'btn btn-primary']) !!}
        </div>
        {!! Form::close() !!}
    </div>

    {{-- DASHBOARD GUIDE VISIBILITY --}}
    <div class="card p-3 mb-2">
        <h3>Dashboard Guide Visibility</h3>
        {!! Form::open(['url' => 'account/guide']) !!}
        <div class="form-group row">
            <label class="col-md-2 col-form-label">Setting</label>
            <div class="col-md-10">
                {!! Form::select(
                    'is_guide_active',
                    [
                        '0' => '0: The guide is disabled and not visible on the dashboard page.',
                        '1' => '1: The guide is visible on the dashboard page.'
                    ],
                    Auth::user()->settings->is_guide_active,
                    ['class' => 'form-control']
                ) !!}
            </div>
        </div>
        <div class="text-right">
            {!! Form::submit('Edit', ['class' => 'btn btn-primary']) !!}
        </div>
        {!! Form::close() !!}
    </div>

    {{-- ALLOW PROFILE COMMENTS --}}
    <div class="card p-3 mb-2">
        <h3>Allow Profile Comments</h3>
        {!! Form::open(['url' => 'account/comments']) !!}
        <p>If turned off, all comments on your profile will be hidden.</p>
        <div class="form-group row">
            <label class="col-md-2 col-form-label">Setting</label>
            <div class="col-md-10">
                {!! Form::select(
                    'allow_profile_comments',
                    [
                        '0' => '0: No one can comment on your profile.',
                        '1' => '1: Users can comment on your profile.'
                    ],
                    Auth::user()->settings->allow_profile_comments,
                    ['class' => 'form-control']
                ) !!}
            </div>
        </div>
        <div class="text-right">
            {!! Form::submit('Edit', ['class' => 'btn btn-primary']) !!}
        </div>
        {!! Form::close() !!}
    </div>

    {{-- CHARACTER COMMENTS --}}
    <div class="card p-3 mb-2">
        <h3>Character Comments</h3>
        <p>If enabled, others will be able to comment on your characters and/or MYO slots.</p>
        {!! Form::open(['url' => 'account/character-comments']) !!}
        <div class="form-group">
            {!! Form::checkbox('character_comments', 1, Auth::user()->settings->character_comments, ['class' => 'form-check-input', 'data-toggle' => 'toggle']) !!}
            {!! Form::label('character_comments', 'Characters', ['class' => 'form-check-label ml-3']) !!}
        </div>
        <div class="form-group">
            {!! Form::checkbox('myo_comments', 1, Auth::user()->settings->myo_comments, ['class' => 'form-check-input', 'data-toggle' => 'toggle']) !!}
            {!! Form::label('myo_comments', 'MYO Slots', ['class' => 'form-check-label ml-3']) !!}
        </div>
        <div class="text-right">
            {!! Form::submit('Edit', ['class' => 'btn btn-primary']) !!}
        </div>
        {!! Form::close() !!}
    </div>

    {{-- AUTO-SELECT FIRST STACK --}}
    <div class="card p-3 mb-2">
        <h3>Auto-Select First Stack</h3>
        {!! Form::open(['url' => 'account/stack-auto-select']) !!}
        <p>
            If enabled, using an item without explicitly selecting a stack will automatically select and use the first stack you own instead of doing nothing.
        </p>
        <div class="form-group row">
            <label class="col-md-2 col-form-label">Setting</label>
            <div class="col-md-10">
                {!! Form::select(
                    'stack_auto_selected',
                    [
                        '0' => '0: Disabled. You must select a stack yourself.',
                        '1' => '1: Enabled. The first stack is used automatically.'
                    ],
                    Auth::user()->settings->stack_auto_selected,
                    ['class' => 'form-control']
                ) !!}
            </div>
        </div>
        <div class="text-right">
            {!! Form::submit('Edit', ['class' => 'btn btn-primary']) !!}
        </div>
        {!! Form::close() !!}
    </div>

    {{-- CHARACTER WARNING VISIBILITY --}}
    <div class="card p-3 mb-2">
        <h3>Character Warning Visibility</h3>
        <p>This setting will change how characters with content warnings are displayed to you.</p>
        {!! Form::open(['url' => 'account/warning']) !!}
        <div class="form-group row">
            <label class="col-md-2 col-form-label">Setting</label>
            <div class="col-md-10">
                {!! Form::select(
                    'content_warning_visibility',
                    [
                        '0' => '0: Character has pop-up warning and censored icons.',
                        '1' => '1: Character has pop-up warnings only.',
                        '2' => '2: No warnings will appear on characters.'
                    ],
                    Auth::user()->settings->content_warning_visibility,
                    ['class' => 'form-control']
                ) !!}
            </div>
        </div>
        <div class="text-right">
            {!! Form::submit('Edit', ['class' => 'btn btn-primary']) !!}
        </div>
        {!! Form::close() !!}
    </div>

    {{-- ADMIN NOTIFICATIONS --}}
    @if (Auth::user()->isStaff && config('lorekeeper.extensions.admin_notifications'))
        <div class="card p-3 mb-2">
            <h3>Admin Notifications</h3>
            {!! Form::open(['url' => 'account/admin-notifs']) !!}
            <div class="form-group row">
                <label class="col-md-2 col-form-label">Setting</label>
                <div class="col-md-10">
                    {!! Form::select(
                        'admin_notifs',
                        [
                            '0' => '0: Do not show number of notifications.',
                            '1' => '1: Show number of waiting notifications.'
                        ],
                        Auth::user()->settings->admin_notifs,
                        ['class' => 'form-control']
                    ) !!}
                </div>
            </div>
            <div class="form-group row">
                <label class="col-md-2 col-form-label">Compact Number</label>
                <div class="col-md-10">
                    {!! Form::select(
                        'admin_notifs_nr_size',
                        [
                            '0' => '0: Do not make number more compact.',
                            '1' => '1: Make notification number more compact.'
                        ],
                        Auth::user()->settings->admin_notifs_nr_size,
                        ['class' => 'form-control']
                    ) !!}
                </div>
            </div>
            <div class="text-right">
                {!! Form::submit('Edit', ['class' => 'btn btn-primary']) !!}
            </div>
            {!! Form::close() !!}
        </div>
    @endif

    {{-- EMAIL ADDRESS --}}
    <div class="card p-3 mb-2">
        <h3>Email Address</h3>
        <p>Changing your email address will require you to re-verify your email address.</p>
        {!! Form::open(['url' => 'account/email']) !!}
        <div class="form-group row">
            <label class="col-md-2 col-form-label">Email Address</label>
            <div class="col-md-10">
                {!! Form::text('email', Auth::user()->email, ['class' => 'form-control']) !!}
            </div>
        </div>
        <div class="text-right">
            {!! Form::submit('Edit', ['class' => 'btn btn-primary']) !!}
        </div>
        {!! Form::close() !!}
    </div>

    {{-- CHANGE USERNAME --}}
    @if (config('lorekeeper.settings.allow_username_changes'))
        <div class="card p-3 mb-2">
            <h3>Change Username</h3>
            @if (config('lorekeeper.settings.username_change_cooldown'))
                <div class="alert alert-info">
                    You can change your username once every {{ config('lorekeeper.settings.username_change_cooldown') }} days.
                </div>
                @if (Auth::user()->logs()->where('type', 'Username Change')->orderBy('created_at', 'desc')->first())
                    <div class="alert alert-warning">
                        You last changed your username on {{ Auth::user()->logs()->where('type', 'Username Change')->orderBy('created_at', 'desc')->first()->created_at->format('F jS, Y') }}.
                        <br />
                        <b>
                            You will be able to change your username again on
                            {{ Auth::user()->logs()->where('type', 'Username Change')->orderBy('created_at', 'desc')->first()->created_at->addDays(config('lorekeeper.settings.username_change_cooldown'))->format('F jS, Y') }}.
                        </b>
                    </div>
                @endif
            @endif
            {!! Form::open(['url' => 'account/username']) !!}
            <div class="form-group row">
                <label class="col-md-2 col-form-label">Username</label>
                <div class="col-md-10">
                    {!! Form::text('username', Auth::user()->name, ['class' => 'form-control']) !!}
                </div>
            </div>
            <div class="text-right">
                {!! Form::submit('Edit', ['class' => 'btn btn-primary']) !!}
            </div>
            {!! Form::close() !!}
        </div>
    @endif

    {{-- CHANGE PASSWORD --}}
    <div class="card p-3 mb-2">
        <h3>Change Password</h3>
        {!! Form::open(['url' => 'account/password']) !!}
        <div class="form-group row">
            <label class="col-md-2 col-form-label">Old Password</label>
            <div class="col-md-10">
                {!! Form::password('old_password', ['class' => 'form-control']) !!}
            </div>
        </div>
        <div class="form-group row">
            <label class="col-md-2 col-form-label">New Password</label>
            <div class="col-md-10">
                {!! Form::password('new_password', ['class' => 'form-control']) !!}
            </div>
        </div>
        <div class="form-group row">
            <label class="col-md-2 col-form-label">Confirm New Password</label>
            <div class="col-md-10">
                {!! Form::password('new_password_confirmation', ['class' => 'form-control']) !!}
            </div>
        </div>
        <div class="text-right">
            {!! Form::submit('Edit', ['class' => 'btn btn-primary']) !!}
        </div>
        {!! Form::close() !!}
    </div>

    {{-- TWO-FACTOR AUTHENTICATION --}}
    <div class="card p-3 mb-2">
        <h3>Two-Factor Authentication</h3>
        <p>Two-factor authentication acts as a second layer of protection for your account. It uses an app on your phone-- such as Google Authenticator-- and information provided by the site to generate a random code that changes frequently.</p>

        <div class="alert alert-info">
            Please note that two-factor authentication is only used when logging in directly to the site (with an email address and password), and not when logging in via an off-site account. If you log in using an off-site account, consider enabling two-factor authentication on that site instead!
        </div>

        @if (!isset(Auth::user()->two_factor_secret))
            <p>In order to enable two-factor authentication, you will need to scan a QR code with an authenticator app on your phone. Two-factor authentication will not be enabled until you do so and confirm by entering one of the codes provided by your authentication app.</p>
            {!! Form::open(['url' => 'account/two-factor/enable']) !!}
            <div class="text-right">
                {!! Form::submit('Enable', ['class' => 'btn btn-primary']) !!}
            </div>
            {!! Form::close() !!}
        @elseif(isset(Auth::user()->two_factor_secret))
            <p>Two-factor authentication is currently enabled.</p>
            <h4>Disable Two-Factor Authentication</h4>
            <p>To disable two-factor authentication, you must enter a code from your authenticator app.</p>
            {!! Form::open(['url' => 'account/two-factor/disable']) !!}
            <div class="form-group row">
                <label class="col-md-2 col-form-label">Code</label>
                <div class="col-md-10">
                    {!! Form::text('code', null, ['class' => 'form-control']) !!}
                </div>
            </div>
            <div class="text-right">
                {!! Form::submit('Disable', ['class' => 'btn btn-primary']) !!}
            </div>
            {!! Form::close() !!}
        @endif
    </div>
@endsection

{{-- MAIN SCRIPTS --}}
@section('scripts')
    @include('js._tinymce_wysiwyg')
    @include('widgets._datetimepicker_js')
    <script>
        var $avatarCrop = $('#avatarCrop');
        var $cropper = $('#cropper');
        var c = null;
        var $x0 = $('#cropX0');
        var $y0 = $('#cropY0');
        var $x1 = $('#cropX1');
        var $y1 = $('#cropY1');
        var zoom = 0;

        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $cropper.attr('src', e.target.result);
                    c = new Croppie($cropper[0], {
                        viewport: {
                            width: 200,
                            height: 200,
                        },
                        boundary: {
                            width: 250,
                            height: 250
                        },
                        update: function() {
                            updateCropValues();
                        }
                    });
                    updateCropValues();
                    $avatarCrop.removeClass('hide');
                    $cropper.removeClass('hide');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        $("#avatar").change(function() {
            readURL(this);
        });

        function updateCropValues() {
            var values = c.get();
            $x0.val(values.points[0]);
            $y0.val(values.points[1]);
            $x1.val(values.points[2]);
            $y1.val(values.points[3]);
        }
    </script>
    @parent
    @if (Auth::user()->isStaff)
        @include('js._website_links_js')
    @endif
@endsection

{{-- BORDER AJAX --}}
@section('scripts')
    @parent
    <script>
        $(document).ready(function() {
            refreshBorder();
        });

        $("#border").change(function() {
            refreshBorder();
        });

        function refreshBorder() {
            var border = $('#border').val();

            $.ajax({
                type: "GET",
                url: "{{ url('account/check-border') }}?border=" + border,
                dataType: "text"
            }).done(function(res) {
                $("#bordervariant").html(res);
            }).fail(function(jqXHR, textStatus, errorThrown) {
                alert("AJAX call failed: " + textStatus + ", " + errorThrown);
            });

            $.ajax({
                type: "GET",
                url: "{{ url('account/check-layers') }}?border=" + border,
                dataType: "text"
            }).done(function(res) {
                $("#layers").html(res);
            }).fail(function(jqXHR, textStatus, errorThrown) {
                alert("AJAX call failed: " + textStatus + ", " + errorThrown);
            });
        };
    </script>
@endsection

{{-- SELECTIZE --}}
@section('scripts')
    @parent
    <script>
        $(document).ready(function() {
            $('.selectize').selectize();
        });
    </script>
@endsection

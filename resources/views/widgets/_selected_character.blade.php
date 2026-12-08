<ul class="text-center">
    <li class="sidebar-header"><a href="{{ url('characters') }}" class="card-link"><i class="fas fa-star fa-shake-icon mr-2"></i>Favorite Character</a></li>

    <li class="sidebar-section p-2">
        @if ($character)
            <div>
                <div class="shine-thumb-container">
                    <a href="{{ $character->url }}"><img src="{{ $character->image->thumbnailUrl }}" class="img-thumbnail" /></a>
                </div>
            </div>
            <div class="mt-1">
                <a href="{{ $character->url }}" class="h5 mb-0">
                    @if (!$character->is_visible)
                        <i class="fas fa-eye-slash"></i>
                    @endif {{ $character->fullName }}
                </a>
            </div>
            {!! config('lorekeeper.extensions.badges_on_user_character_page') ? $character->miniBadge : '' !!}
            <div class="small">
                {!! $character->image->species_id ? $character->image->species->displayName : 'No Species' !!}
                @if (count($character->image->content_warnings ?? []) && (!Auth::check() || (Auth::check() && Auth::user()->settings->content_warning_visibility < 2)))
                    <p class="mb-0"><span class="text-danger mr-1"><strong>Character Warning:</strong></span> {{ implode(', ', $character->image->content_warnings) }}</p>
                @endif
            </div>
        @else
            <p>{{ Auth::check() && Auth::user()->id == $user->id ? 'You have' : 'This user has' }} no selected character...</p>
        @endif
    </li>
</ul>

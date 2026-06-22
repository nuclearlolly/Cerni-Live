
<ul class="text-center">
    <li class="sidebar-header"><a href="{{ url('characters') }}" class="card-link"><i class="fas fa-star fa-shake-icon mr-2"></i>Favorite Character</a></li>

    <li class="sidebar-section p-2">
        @if($character)
            <div>
                <div class="shine-thumb-container">
                <a href="{{ $character->url }}"><img src="{{ $character->image->thumbnailUrl }}" class="img-thumbnail" /></a>
                </div>
            </div>
            <div class="mt-1">
                    <a href="{{ $character->url }}" class="h5 mb-0"> @if(!$character->is_visible) <i class="fas fa-eye-slash"></i> @endif {{ $character->fullName }}</a>
            </div>
        @else
            <p>{{ Auth::check() && Auth::user()->id == $user->id ? 'You have' : 'This user has' }} no selected character...</p>
        @endif
    </li>
</ul>
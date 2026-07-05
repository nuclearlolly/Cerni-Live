<ul class="text-center">
    <li class="sidebar-header"><a href="http://localhost/prompts/13" class="card-link"><i class="fas fa-star fa-shake-icon mr-2"></i>Star of the month!</a></li>

    <li class="sidebar-section p-2">
        @if (isset($featured) && $featured)
            <div>
                <div class="shine-thumb-container">
                <a href="{{ $featured->url }}"><img src="{{ $featured->image->thumbnailUrl }}" class="img-thumbnail" /></a>
                </div>
            </div>
            <div class="mt-1">
                <a href="{{ $featured->url }}" class="h5 mb-0">
                    @if (!$featured->is_visible)
                        <i class="fas fa-eye-slash"></i>
                    @endif {{ $featured->fullName }}
                </a>
            </div>
            <div class="small">
                {!! $featured->displayOwner !!}
            </div>
        @else
            <p>There is no featured character.</p>
        @endif
    </li>
</ul>

<ul class="text-center align-items-center">
    <li class="sidebar-header"><a href="http://localhost/Archives" class="card-link"><i class="fas fa-star fa-shake-icon mr-2"></i>World Facts and Tips:</a></li>

    <li class="sidebar-section text-center align-items-center">
        <div class="card-body">
            <strong id="factDisplay"></strong>
        </div>
    </li>
</ul>
<script>
    (function newFact() {
        const facts = [
            '"Some say that the color of your horn can determine what sort of personality you have!"',
            '"Make sure to visit your Cerni page and bond with their pets everyday! Also do not forget to collect pet drops!"',
            '"Fawns are born with their hooves covered by a soft, rubbery protective layer called eponychium, or more commonly known as "fairy fingers"!"',
            '"If you complete a certain amount of prompts a month, you get special rewards!"',
            '"It is believes that Cerni and Dramodos have been fierce rivals since the beginning of time."',
            '"Make sure to check your dailies every day to win special rewards!"',
            '"Cerni actually have metallic golden blood; it has made some fae creature believe they bleed literal gold, but such is not the case."',
        ];
        const randomFact = Math.floor(Math.random() * facts.length);
        document.getElementById('factDisplay').innerHTML = facts[randomFact];
    })();
</script>

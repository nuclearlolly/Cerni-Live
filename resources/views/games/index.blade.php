@extends('games.layout')

@section('games-title')
    Games Index
@endsection

@section('games-content')
    {!! breadcrumbs(['Games' => 'games']) !!}

    <h1>
        <img class="img-fluid" style="max-width:40px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716169_vhqVbYs0ZYhd3Fk.webp">
        Arcade
    </h1>

    <div class="row align-items-center justify-content-center mb-3">
        <div class="col-md-3 text-center speech-icon">
            <a href="http://localhost/character/NPC-003"><img class="img-thumbnail"
                    src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dm5d0re-04666db1-d70f-4339-a1ef-d982527f7cb8.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG01ZDByZS0wNDY2NmRiMS1kNzBmLTQzMzktYTFlZi1kOTgyNTI3ZjdjYjgucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.ME2zVbx3qtkFZbzLYIkPiMiczDTJvfoqa7DS2QxwhbM"
                    style="height: 190px; width: 190px;"></a>
        </div>
        <div class="col-md-8">
            <div class="card speech">
                <div class="card-body">
                    <p class="typewriter"> "Ohohoh finally someone who wants to have some fun! Now, do you know how to have some real <strong>fun</strong>? Tricky question right. Anyway, name's <strong>Roxy</strong>; you can come here to have some fun
                        with our minigames, win rewards, and even try your luck! Certain games can be played <strong>daily or weekly.</strong>" </p>
                </div>
            </div>
        </div>
    </div>

    @foreach ($games as $categoryId => $categorygames)
        <div class="card mb-3">
            <div class="card-header text-center">
                <h3>{{ $categoryId !== '' ? $categories[$categoryId]->name : 'Miscellaneous' }}</h3>
            </div>
            <div class="card-body">
                {!! $categoryId !== '' ? $categories[$categoryId]->parsed_description : '' !!}
                <div class="row shops-row">
                    @foreach ($categorygames as $game)
                        <div class="col-md-3 col-6 mb-3 text-center">
                            @if ($game->has_image)
                                <div class="game-image">
                                    <a href="{{ $game->url }}"><img src="{{ $game->gameImageUrl }}" alt="{{ $game->name }}" /></a>
                                </div>
                            @endif
                            <div class="game-name mt-1">
                                <h5>{!! $game->displayName !!}</h5>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endforeach
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const elements = document.querySelectorAll(".typewriter");

            elements.forEach((element, index) => {
                const fullHTML = element.innerHTML;
                element.innerHTML = "";

                let i = 0;

                setTimeout(() => {
                    const typing = setInterval(() => {
                        element.innerHTML = fullHTML.slice(0, i);
                        i++;

                        if (i > fullHTML.length) {
                            clearInterval(typing);
                        }
                    }, 30);
                }, index * 3500);
            });
        });
    </script>
@endsection

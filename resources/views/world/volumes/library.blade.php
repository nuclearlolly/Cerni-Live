@extends('world.layout')

@section('title')
    Library
@endsection

@section('content')
    {!! breadcrumbs(['World' => 'world', ucfirst(__('volumes.library')) => 'world/' . __('volumes.library')]) !!}
    <h1><img class="img-fluid" style="max-width:40px;" src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA"> Library</h1>
    <div class="row align-items-center justify-content-center mb-3">
        <div class="col-md-3 text-center speech-icon">
            <a href="http://localhost/character/NPC-003"><img class="img-thumbnail" src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dm5d0re-04666db1-d70f-4339-a1ef-d982527f7cb8.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG01ZDByZS0wNDY2NmRiMS1kNzBmLTQzMzktYTFlZi1kOTgyNTI3ZjdjYjgucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.ME2zVbx3qtkFZbzLYIkPiMiczDTJvfoqa7DS2QxwhbM" style="height: 190px; width: 190px;"></a>
        </div>
        <div class="col-md-8">
            <div class="card speech">
                <div class="card-body">
                    <p class="typewriter"> "Ooo a visitor! Welcome to the <strong>Gallery</strong>, here you can find all of the wonderful work our community has done! I am <strong>Vivo</strong>, if you need anything, just yell my name! Oh, you don't know how to use the gallery? No biggie! Click on the <strong>Guide</strong> below to learn how to upload your prompt work!" </p>
                </div>
            </div>
        </div>
    </div>

{!! Form::open(['method' => 'GET', 'class' => '']) !!}
<div class="card mb-2">
    <div class="card-body">
        <h5 class="mb-3"><i class="fas fa-search text-green mr-2"></i>Quick Search</h5>
        <div class="row">
            <div class="col-md-4 mb-3">
                Book Name:
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fas fa-book-open"></i></span>
                    </div>
                    {!! Form::text('name', Request::get('name'), ['class' => 'form-control', 'placeholder' => 'Name']) !!}
                </div>
            </div>
            <div class="col-md-4 mb-3">
                Bookshelves:
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fas fa-book"></i></span>
                    </div>
                    {!! Form::select('bookshelf_id', $bookshelfOptions, Request::get('bookshelf_id'), ['class' => 'form-control']) !!}
                </div>
            </div>
            <div class="col-md-4 mb-3">
                {!! Form::label('Tags') !!}{!! add_help('Select one or more tags to filter ' . __('volumes.books') . ' by.') !!}
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fas fa-tag"></i></span>
                    </div>
                    {!! Form::select('tags[]', $tags, Request::get('tags'), [
                        'id' => 'tagList',
                        'class' => 'form-control',
                        'multiple',
                        'placeholder' => 'Tag(s)',
                    ]) !!}
                </div>
            </div>
        </div> 
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div class="form-inline mb-2 mb-md-0">
                <span style="padding-right:8px;"> Sort: </span>
                    {!! Form::select(
                        'sort',
                        [
                            'alpha' => 'Sort Alphabetically (A-Z)',
                            'alpha-reverse' => 'Sort Alphabetically (Z-A)',
                            'newest' => 'Newest First',
                            'oldest' => 'Oldest First',
                         ],
                        Request::get('sort') ?: 'category',
                        ['class' => 'form-control'],
                    ) !!}
            </div>
            {!! Form::submit('Search', ['class' => 'btn btn-primary']) !!}
        </div>
        {!! Form::close() !!}
    </div>
</div>

<img class="img-fluid w-100" src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmsi7zl-62f4af97-b9df-4f8a-b41d-996377c03c1f.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1zaTd6bC02MmY0YWY5Ny1iOWRmLTRmOGEtYjQxZC05OTYzNzdjMDNjMWYucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.1LXy4-51EOQVH2qCtWtfNL9HK7S2PuXhQDqbeJYlHFE">
    {!! $books->render() !!}
    <div class="row books-row">
        @if ($books->count())
            @foreach ($books as $categoryId => $categorybooks)
                <div class="col-md-12" style="padding:0px;">
                    <div class="img-fluid bookshelf-header">
                    <div class="card text-center" style="background-color: #ffcd9b !important;">
                        <div class="card-header d-flex flex-wrap no-gutters">
                            <h1 class="col-12">
                                {!! isset($bookshelves[$categoryId]) ? '' . '<img src="' . $bookshelves[$categoryId]->imageUrl . '" style="margin-right: 10px">' . '' : ' ' !!} {!! isset($bookshelves[$categoryId]) ? '' . $bookshelves[$categoryId]->displayName . '' : 'Miscellaneous' !!} {!! isset($bookshelves[$categoryId]) ? '' . '<img src="' . $bookshelves[$categoryId]->imageUrl . '" style="margin-left: 10px">' . '' : ' ' !!}
                            </h1>
                            <div class="col-12 text-center">
                                {!! isset($bookshelves[$categoryId]) ? '' . $bookshelves[$categoryId]->summary . '' : ' ' !!}
                            </div>
                        </div>
                    </div>
                    </div>
                </div>
                <div class="img-fluid bookshelf-interior">
                <div class="card-body" style="padding:0px;" id="{!! isset($bookshelves[$categoryId]) ? str_replace(' ', '', $bookshelves[$categoryId]->name) : 'miscellaneous' !!}">
                    @foreach ($categorybooks->chunk(3) as $chunk)
                        <div class="row">
                            @foreach ($chunk as $bookId => $book)
                                @include('world.volumes._book_entry', [
                                    'book' => $book,
                                    'isAdmin' => false,
                                ])
                            @endforeach                            
                        </div>
                    @endforeach
                </div>
                </div>
            @endforeach
        @endif
    </div>
    {!! $books->render() !!}
    <img class="img-fluid w-100" src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmsi7z5-bbb4b872-3048-4b6b-98a5-68642ae4c6ea.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1zaTd6NS1iYmI0Yjg3Mi0zMDQ4LTRiNmItOThhNS02ODY0MmFlNGM2ZWEucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.B_lJ-qEnUO4QCo0HELq0v34gonNFGNBw0XTwTvZXuN8">
    <div class="text-center mt-4 small text-muted">{{ $books->total() }} result{{ $books->total() == 1 ? '' : 's' }} found.</div>
    
@endsection
<style>
label {
    display: inline-block;
    margin-bottom: 0rem !important;
}

.bookshelf-interior {
    width: 100%;
    
    background-image: url("https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmsid33-95d2c373-8bdc-4682-a500-481854f0708f.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1zaWQzMy05NWQyYzM3My04YmRjLTQ2ODItYTUwMC00ODE4NTRmMDcwOGYucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.0wtYzqUelp_JfJ9de98VERv8MvaS20y7SjClegjZbvc");
    background-repeat: repeat-y;
    background-position: center top;
    background-size: 100% auto;
    padding: 1% 12%;
    box-sizing: border-box;

}

.bookshelf-header {
    width: 100%;
    
    background-image: url("https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmsidte-e957afee-df87-4239-a643-0435246d3f1a.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1zaWR0ZS1lOTU3YWZlZS1kZjg3LTQyMzktYTY0My0wNDM1MjQ2ZDNmMWEucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.KDrfcj13sYFNXSeaKaBX0xQeEOphtYpjAQGiONICnk0");
    background-repeat: no-repeat;
    background-position: center top;
    background-size: 100% 100%;
    padding: 0% 12%;
    box-sizing: border-box;

}
</style>
@section('scripts')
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

        $(document).ready(function() {
            $('#tagList').selectize({
                maxItems: 10
            });
        });
        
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

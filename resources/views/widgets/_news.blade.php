<div class="card text-center h-100">
    <div class="card-header" style="padding-bottom:0px;">
        <h4><i class="fas fa-newspaper"></i> Recent News</h4>
    </div>

    <div class="card-body" style="padding-top:0px;">
        <div class="row justify-content-center">
            @if ($newses->count())
                @foreach ($newses as $news)
                    <div class="col-md-4 col-6 text-center" style="padding-left:9px !important; padding-right:9px !important;">
                        <div class="card h-100">
                            <div class="card-body" style="padding-bottom:5px;">
                                <h5 class="mb-0">
                                    {!! $news->displayName !!}
                                </h5>
                                <span class="small">
                                    {!! $news->post_at ? pretty_date($news->post_at) : pretty_date($news->created_at) !!}
                                </span>
                                @if ($textPreview)
                                    <p class="mt-1">
                                        {!! substr(strip_tags(str_replace('<br />', '&nbsp;', $news->parsed_text)), 0, 140) !!}...
                                        <a href="{!! $news->url !!}">Read more...</a>
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                    {{--
                    <div class="col-md-4 col-6 text-center news-column" style="color: #9B4027;">
                        <img class="img-fluid" src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmszja1-b0e975a9-a3dc-46e2-af5d-6b0974ab1442.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1zemphMS1iMGU5NzVhOS1hM2RjLTQ2ZTItYWY1ZC02YjA5NzRhYjE0NDIucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.v2e5fjMwoO4iAFpgZO9f0TurMtgt76JyBxT5pvS2GwU">
                        <div class="scroll scroll-card">
                            <div class="card-body" style="padding: 0px 35px 0px;">
                                <h5 class="mb-0">
                                    {!! $news->displayName !!}
                                </h5>
                                <span class="small"> {!! $news->post_at ? pretty_date($news->post_at) : pretty_date($news->created_at) !!}
                                </span>
                                @if ($textPreview)
                                    <p class="mt-1 mb-0">{!! substr(strip_tags(str_replace('<br />','&nbsp;', $news->parsed_text)),0,100) !!}...
                                        <a href="{!! $news->url !!}">
                                            Read more...
                                        </a>
                                    </p>
                                @endif
                            </div>
                        </div>
                        <img class="img-fluid" src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmszj9q-1d67988d-7fdc-468c-92af-45e46a7a3fe8.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1zemo5cS0xZDY3OTg4ZC03ZmRjLTQ2OGMtOTJhZi00NWU0NmE3YTNmZTgucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.FmbcPC_7xBuAV8o8ZnXZo3DlYh1ogpi4n6O5iUqGwFU">
                    </div>
                --}}
                @endforeach
            @else
                <div class="text-center">
                    <h5 class="text-muted">There is no news.</h5>
                </div>
            @endif
        </div>
    </div>
</div>

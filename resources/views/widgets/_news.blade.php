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
                @endforeach
            @else
                <div class="col-12 text-center">
                    <h5 class="text-muted">There is no news.</h5>
                </div>
            @endif
        </div>
    </div>
</div>

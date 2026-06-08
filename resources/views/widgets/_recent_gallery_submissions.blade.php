@if (config('lorekeeper.extensions.show_all_recent_submissions.enable') && config('lorekeeper.extensions.show_all_recent_submissions.section_on_front'))
    <div class="card text-center">
        <div class="card-header" style="padding-bottom:0px;">
            <h4><i class="fas fa-palette"></i> Recent Gallery Submissions</h4>
        </div>
        <div class="card-body">
            <div class="row">
                @if (count($gallerySubmissions))
                    @foreach ($gallerySubmissions as $gallerySubmission)
                        <div class="col col-6 profile-inventory-item">
                            @include('galleries._thumb', ['submission' => $gallerySubmission, 'gallery' => false])
                        </div>
                    @endforeach
                @else
                    <div class="col-12">No Gallery Submissions.</div>
                @endif
                <div class="col-12"><a class="float-right" href="gallery/all">View all Recent Submissions...</a></div>
            </div>
        </div>
    </div>
@endif

<div class="card my-2 text-center">
    <div class="card-header">
        <h4><i class="fas fa-user-plus"></i> From People You Watch</h4>
    </div>
    <div class="card-body">
        <div class="row">
            @if(count($watchedSubmissions))
                @foreach($watchedSubmissions as $submission)
                    <div class="col-md-3 col-6 mb-2">
                        @include('galleries._thumb', ['submission' => $submission])
                    </div>
                @endforeach
            @else
                <div class="col-12">You don't watch anyone yet.</div>
            @endif
                <div class="col-12"><a class="float-right" href="account/watching">View all People You Watch...</a></div>
        </div>
    </div>
</div>

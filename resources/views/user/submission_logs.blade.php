@extends('user.layout')

@section('profile-title')
    {{ $user->name }}'s Submissions
@endsection

@section('profile-content')
    {!! breadcrumbs(['Users' => 'users', $user->name => $user->url, 'Submissions' => $user->url . '/submissions']) !!}

    <h1>
        <img class="img-fluid" style="max-width:40px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716169_vhqVbYs0ZYhd3Fk.webp"> {!! $user->displayName !!}'s Submissions
    </h1>

    <div>
        {!! Form::open(['method' => 'GET', 'class' => '']) !!}
        <div class="form-inline justify-content-end">
            <div class="form-group ml-3 mb-2 col-3">
                {!! Form::select('prompt_ids[]', $prompts, Request::get('prompt_ids'), ['class' => 'form-control selectize col-12', 'multiple', 'placeholder' => 'Any Prompt']) !!}
            </div>
            <div class="form-group ml-1 mb-3">
                {!! Form::select(
                    'sort',
                    [
                        'newest' => 'Newest First',
                        'oldest' => 'Oldest First',
                    ],
                    Request::get('sort') ?: 'newest',
                    ['class' => 'form-control'],
                ) !!}
            </div>
            <div class="form-group ml-3 mb-3">
                {!! Form::submit('Search', ['class' => 'btn btn-primary']) !!}
            </div>
        </div>
        {!! Form::close() !!}
    </div>

    {!! $logs->render() !!}
    <div class="mb-4 logs-table">
        <div class="logs-table-header">
            <div class="row">
                <div class="col-12 col-md-2">
                    <div class="logs-table-cell">Prompt</div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="logs-table-cell">Link</div>
                </div>
                <div class="col-6 col-md-5">
                    <div class="logs-table-cell">Date</div>
                </div>
            </div>
        </div>
        <div class="logs-table-body">
            @foreach ($logs as $log)
                <div class="logs-table-row">
                    <div class="row flex-wrap">
                        <div class="col-12 col-md-2">
                            <div class="logs-table-cell">
                                {!! $log->prompt_id ? $log->prompt->displayName : '<span class="badge alert-light">Claim</span>' !!}
                            </div>
                        </div>
                        <div class="col-6 col-md-4">
                            <div class="logs-table-cell">
                                <span class="ubt-texthide">
                                    @if ($log->gallerySubmission)
                                        <a class="btn btn-sm btn-light" href="{{ $log->gallerySubmission->url }}">Gallery Submission #{{ $log->gallerySubmission->id }}</a>
                                    @else
                                        <a href="{{ $log->url }}">{{ $log->url }}</a>
                                    @endif
                                </span>
                            </div>
                        </div>
                        <div class="col-6 col-md-5">
                            <div class="logs-table-cell">
                                {!! pretty_date($log->created_at) !!}
                            </div>
                        </div>
                        <div class="col-6 col-md-1">
                            <div class="logs-table-cell">
                                <a href="{{ $log->viewUrl }}" class="btn btn-primary btn-sm py-0 px-1">Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    {!! $logs->render() !!}
    <div class="text-center mt-4 small text-muted">{{ $logs->total() }} result{{ $logs->total() == 1 ? '' : 's' }} found.</div>
@endsection
@section('scripts')
    <script>
        $(document).ready(function() {
            $('.selectize').selectize();
        });
    </script>
@endsection

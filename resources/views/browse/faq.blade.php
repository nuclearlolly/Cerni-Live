@extends('layouts.app')

@section('title')
    Frequently Asked Questions
@endsection

@section('content')
    {!! breadcrumbs(['FAQ' => 'faq']) !!}
    <h1><img class="img-fluid" style="max-width:40px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716169_vhqVbYs0ZYhd3Fk.webp"> FAQ</h1>
    <div class="alert alert-info mb-3">
        <div class="pr-2">
            <em class="fas fa-info-circle"></em>
            You can search the FAQ by tag, category, or keyword. If you can't find what you're looking for, feel free to reach out to staff.
        </div>
    </div>
    <div class="card mb-4">
            <div class="card-body">
                <h5 class="mb-2"><i class="fas fa-search text-green mr-2"></i>Quick Search</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        Search by Keyword(s):
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-coins"></i></span>
                            </div>
                            {!! Form::text('name', Request::get('name'), ['class' => 'form-control', 'placeholder' => 'Name']) !!}
                            {!! Form::text('content', null, ['class' => 'form-control', 'id' => 'search', 'placeholder' => 'Search by Keyword(s)']) !!}
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        Categories:
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-list"></i></span>
                            </div>
                            {!! Form::select('tags[]', $tags, null, ['class' => 'form-control', 'multiple', 'id' => 'tags', 'placeholder' => 'Select Categories']) !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <div id="results" class="mb-3">
        @include('browse._faq_content', ['faqs' => $faqs])
    </div>
@endsection
@section('scripts')
    <script>
        $(document).ready(function() {
            @if ($id)
                // open modal
                loadModal('{{ url('faq') }}/modal/{{ $id }}', 'FAQ Question');
            @endif

            // check if there are any tags in the url
            let url = new URL(window.location.href);
            let tags = url.searchParams.get('tags');
            if (tags) {
                search(tags.toLowerCase().split(','));
            }

            $('#tags').selectize({
                maxItems: 5
            });

            // search on keyword change
            $('#search').change(function(e) {
                e.preventDefault();
                let search = $(this).val();
                let tags = $('#tags').val();
                // ajax
                $.ajax({
                    url: '{{ url('faq/search') }}',
                    type: 'GET',
                    data: {
                        content: search,
                        tags: tags
                    },
                    success: function(data) {
                        $('#results').fadeOut(200);
                        $('#results').html(data);
                        $('#results').fadeIn(200);
                    }
                });
            });

            // search on tag change
            $('#tags').change(function(e) {
                e.preventDefault();
                let tags = $(this).val();
                search(tags);
            });

            $('.faq-link').click(function(e) {
                e.preventDefault();
                let id = $(this).data('id');
                loadModal('{{ url('faq') }}/modal/' + id, 'FAQ Question');
            });

            function search(tags = null) {
                // ajax
                let search = $('#search').val();
                if (tags) {
                    // set tags in selectize
                    $('#tags').val(tags);
                }

                $.ajax({
                    url: '{{ url('faq/search') }}',
                    type: 'GET',
                    data: {
                        content: search,
                        tags: tags
                    },
                    success: function(data) {
                        $('#results').fadeOut(200);
                        $('#results').html(data);
                        $('#results').fadeIn(200);
                    }
                });
            }
        });
    </script>
@endsection

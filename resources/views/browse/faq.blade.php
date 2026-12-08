@extends('layouts.app')

@section('title')
    Frequently Asked Questions
@endsection

@section('content')
    {!! breadcrumbs(['FAQ' => 'faq']) !!}
    <h1><img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        FAQ</h1>
    <p>
        You can search the FAQ by tag, category, or keyword. If you can't find what you're looking for, feel free to reach out to staff.
    </p>

    {{-- search bar --}}
    <div class="form-group">
        {!! Form::text('content', null, ['class' => 'form-control col-md-8 mx-auto', 'id' => 'search', 'placeholder' => 'Search by Keyword(s)']) !!}
    </div>
    <div class="form-group">
        {!! Form::select('tags[]', $tags, null, ['class' => 'form-control col-md-6 mx-auto', 'multiple', 'id' => 'tags', 'placeholder' => 'Select Categories']) !!}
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

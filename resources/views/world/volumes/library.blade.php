@extends('world.layout')

@section('title')
    Library
@endsection

@section('content')
    {!! breadcrumbs(['World' => 'world', ucfirst(__('volumes.library')) => 'world/' . __('volumes.library')]) !!}
    <h1><img class="img-fluid" style="max-width:40px;" src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA"> Library</h1>
    <p>Here at the Library, you can see all available {{ __('volumes.books') }} as well as the
        {{ __('volumes.volumes') }} contained within them.</p>

    <div>
{!! Form::open(['method' => 'GET', 'class' => '']) !!}
<div class="card mb-4">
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
</div>
    {!! $books->render() !!}
    <div class="row books-row">
        @if ($books->count())
            @foreach ($books as $categoryId => $categorybooks)
                <div class="col-md-12">
                    <div class="card mb-2 text-center">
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
                <div class="card-body" id="{!! isset($bookshelves[$categoryId]) ? str_replace(' ', '', $bookshelves[$categoryId]->name) : 'miscellaneous' !!}">
                    @foreach ($categorybooks->chunk(4) as $chunk)
                        <div class="row mb-3">
                            @foreach ($chunk as $bookId => $book)
                                @include('world.volumes._book_entry', [
                                    'book' => $book,
                                    'isAdmin' => false,
                                ])
                            @endforeach
                        </div>
                    @endforeach
                </div>
            @endforeach
        @endif
    </div>
    {!! $books->render() !!}
    </div>
    <div class="text-center mt-4 small text-muted">{{ $books->total() }} result{{ $books->total() == 1 ? '' : 's' }} found.</div>
@endsection
<style>
label {
    display: inline-block;
    margin-bottom: 0rem !important;
}
</style>
@section('scripts')
    <script>
        $(document).ready(function() {
            $('#tagList').selectize({
                maxItems: 10
            });
        });
    </script>
@endsection

@extends('home.layout')

@section('home-title')
    Record Book
@endsection

@section('home-content')
    {!! breadcrumbs(['Record Book' => 'record-book']) !!}
    <h1>
        <img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        My Record Book
    </h1>

    <p>Here is a record of all items you've ever owned, and ones you've yet to receive.</p>

    <style>
        img {
            transition: all 0.2s ease-in-out;
        }

        img:hover {
            scale: 1.1;
        }
    </style>

    @foreach ($items as $categoryId => $categoryItems)
        <div class="card mb-2">
            <h5 class="card-header">
                {!! isset($categories[$categoryId]) ? '<a href="' . $categories[$categoryId]->searchUrl . '">' . $categories[$categoryId]->name . '</a>' : 'Miscellaneous' !!}
                <a class="small inventory-collapse-toggle collapse-toggle" href="#categoryId_{!! isset($categories[$categoryId]) ? $categories[$categoryId]->id : 'miscellaneous' !!}" data-toggle="collapse">Show</a>
            </h5>
            <div class="card-body p-2 collapse show row" id="categoryId_{!! isset($categories[$categoryId]) ? $categories[$categoryId]->id : 'miscellaneous' !!}">
                @foreach ($categoryItems as $item)
                    <div class="col-lg-3 col-sm-4 col-12 text-center">
                        <a href="{{ $item->idUrl }}">
                            @php
                                $check = !$user->items()->where('item_id', $item->id)->exists();
                            @endphp
                            @if ($item->has_image)
                                <img src="{{ $item->imageUrl }}" class="img-fluid" style="{{ $check ? 'filter: grayscale(50%)  blur(.15em); opacity: 0.75;' : '' }}" alt="{{ $item->name }}" />
                            @endif
                            <div>
                                {!! $check ? '<p class="text-danger mb-0">Not Unlocked</p>' : '' !!}
                                <h5>{{ $item->name }}</h5>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
@endsection

@extends('layouts.app')
@section('title', 'علاقه مندی ها')
@section('breadcrumb')
    @include('partials.breadcrumb', ['items' => [
        ['label' => 'علاقه مندی ها'],
    ]])
@endsection

@section('content')

<div class="favorites-container">

    <h2>❤️ کتاب‌های مورد علاقه من</h2>

    @if($books->count() > 0)

        <div class="books-grid">

            @foreach($books as $book)

                <div class="book-card">

                    @php
                        $bookImage = $book->images->firstWhere('is_primary', true)
                            ?? $book->images->first();
                    @endphp

                    @if($bookImage && $bookImage->image)

                        <img
                            src="{{ asset('storage/' . $bookImage->image) }}"
                            alt="{{ $book->title }}"
                            class="book-image">

                    @else

                        <div class="book-no-image">
                            تصویر موجود نیست
                        </div>

                    @endif

                    <h3 class="book-title">{{ $book->title }}</h3>

                     <p class="book-author">نویسنده: {{ $book->author }}</p>

                    <div class="book-card-badges">
                        @include('partials.condition-badge', ['condition' => $book->condition])
                    </div>

                    <p class="book-price">{{ fa_num(number_format($book->price)) }} تومان</p>

                    <a href="{{ route('books.show', $book->id) }}" class="seller-edit-button">
                        مشاهده کتاب
                    </a>

                    <form action="{{ route('favorites.toggle', $book->id) }}" method="POST">
                        @csrf

                        <button type="submit" class="favorite-button active">
                            ❤️ حذف از علاقه مندی ها
                        </button>

                    </form>

                </div>

            @endforeach

        </div>

        <div class="seller-pagination">
            @include('partials.pagination', ['paginator' => $books])
        </div>

    @else

        <div class="empty-favorites">
            <h3>هنوز کتابی به علاقه مندی هایت اضافه نکرده ای.</h3>

        <form action="{{ route('books.index') }}" method="GET">

        @csrf

        <button type="submit" class="button"> بازگشت به فروشگاه  </button>

        </form>
        </div>

    @endif

</div>

@endsection
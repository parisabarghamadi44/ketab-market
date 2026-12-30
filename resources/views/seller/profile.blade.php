@extends('layouts.app')
@section('title', 'پروفایل فروشنده')
@section('content')

<div class="seller-profile-container">
 <h2>پروفایل فروشنده</h2>
    <div class="seller-profile-header">
       

        <div class="seller-avatar">
            {{ mb_substr($seller->name, 0, 1) }}
        </div>

        <div class="seller-profile-info">

            <h1>{{ $seller->name }}</h1>

            <div class="seller-profile-stat">
                <strong>{{ $totalBooks }}</strong>
                <span>کتاب موجود</span>
            </div>

        </div>

    </div>

    <div class="seller-profile-books">

        <h2>کتاب‌های موجود این فروشنده</h2>

        @if($books->count() > 0)

            <div class="books-grid">

                @foreach($books as $book)

                    <div class="book-card">

                        @php
                            $primaryImage = $book->images->firstWhere('is_primary', true)
                                ?? $book->images->first();
                        @endphp

                        @if($primaryImage)
                            <img
                                src="{{ asset('storage/' . $primaryImage->image) }}"
                                alt="{{ $book->title }}"
                                class="book-image"
                            >
                        @elseif($book->image)
                            <img
                                src="{{ asset('storage/' . $book->image) }}"
                                alt="{{ $book->title }}"
                                class="book-image"
                            >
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

                        <p class="book-price">
                            {{ fa_num(number_format($book->price)) }}
                            تومان
                        </p>

                        <a
                            href="{{ route('books.show', $book->id) }}"
                            class="back-button"
                        >
                            مشاهده کتاب
                        </a>

                    </div>

                @endforeach

            </div>

            

        @else

            <p>این فروشنده در حال حاضر کتاب موجودی ندارد.</p>

        @endif

    </div>

</div>

@endsection
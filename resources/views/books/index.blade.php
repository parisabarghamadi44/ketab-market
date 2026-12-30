
@extends('layouts.app')

@section('title', 'تمام کتاب‌ها')

@section('breadcrumb')
    @include('partials.breadcrumb', ['items' => [
        ['label' => 'کتاب‌های فروشگاه'],
    ]])
@endsection

@section('content')

<div class="all-books-container">

    <h2>کتاب‌های فروشگاه</h2>


<form action="{{ route('books.index') }}" method="GET" class="book-filter-form">

    {{-- ردیف اول --}}
    <div class="filter-top-row">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="جستجوی نام کتاب یا نویسنده..."
            class="filter-search"
        >

        <select name="category" class="filter-category">
            <option value="">همه دسته‌بندی‌ها</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ request('category') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <select name="province" class="filter-province">
            <option value="">همه استان‌ها</option>
            @foreach(config('provinces', []) as $province)
                <option value="{{ $province }}" @selected(request('province') == $province)>
                    {{ $province }}
                </option>
            @endforeach
        </select>

        <select name="condition" class="filter-condition">

    <option value="">همه وضعیت‌ها</option>

    <option value="new"
        @selected(request('condition') == 'new')>
        نو
    </option>

    <option value="very_good"
        @selected(request('condition') == 'very_good')>
        بسیار خوب
    </option>

    <option value="good"
        @selected(request('condition') == 'good')>
        خوب
    </option>

    <option value="acceptable"
        @selected(request('condition') == 'acceptable')>
        قابل قبول
    </option>

</select>
    </div>

  
<div class="filter-bottom-row">

    <input
        type="number"
        name="min_price"
        value="{{ request('min_price') }}"
        placeholder="حداقل قیمت"
    >

    <input
        type="number"
        name="max_price"
        value="{{ request('max_price') }}"
        placeholder="حداکثر قیمت"
    >

   <select name="sort">
    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>
        جدیدترین
    </option>

    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>
        قدیمی‌ترین
    </option>

    <option value="cheapest" {{ request('sort') == 'cheapest' ? 'selected' : '' }}>
        ارزان‌ترین
    </option>

    <option value="expensive" {{ request('sort') == 'expensive' ? 'selected' : '' }}>
        گران‌ترین
    </option>
</select>

    <button type="submit" class="filter-submit">
        اعمال فیلتر
    </button>

    <a href="{{ route('books.index') }}" class="filter-reset">
        پاک کردن فیلترها
    </a>

</div>


</form>


    <div class="all-books-grid">

        @foreach($books as $book)
            <div class="book-card">

                <div class="book-image">
                    @php
    $bookImage = $book->images
        ->firstWhere('is_primary', true)
        ?? $book->images->first();
@endphp

@if($bookImage && $bookImage->image)

    <img
        src="{{ asset('storage/' . $bookImage->image) }}"
        alt="{{ $book->title }}"
        class="book-cover"
    >

@else

    <span>بدون تصویر</span>

@endif
                </div>

                <div class="book-details">

                    <h3 class="book-title">
                        {{ $book->title }}
                    </h3>

                    <p class="book-author">
                        نویسنده: {{ $book->author }}
                    </p>

                    <p class="book-category">
                        دسته‌بندی: {{ $book->category->name ?? 'بدون دسته‌بندی' }}
                    </p>

                    <div class="book-card-badges">
                        @include('partials.condition-badge', ['condition' => $book->condition])
                    </div>

                    <p class="book-price">
                        {{ fa_num(number_format($book->price)) }} تومان
                    </p>

                    <a href="{{ route('books.show', $book->id) }}"
                       class="book-details-btn">
                        مشاهده جزئیات
                    </a>

                </div>

            </div>
        @endforeach

    </div>

    <div class="seller-pagination books-pagination">
        @include('partials.pagination', ['paginator' => $books])
    </div>

</div>

@endsection

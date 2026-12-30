@extends('layouts.app')

@section('title', $category->name)

@section('breadcrumb')
    @include('partials.breadcrumb', ['items' => [
        ['label' => 'کتاب‌های فروشگاه', 'url' => route('books.index')],
        ['label' => $category->name],
    ]])
@endsection

@section('content')

<div class="all-books-container  ">

    <h2>کتاب‌های دسته {{ $category->name }}</h2>
<form action="{{ route('categories.show', $category->slug) }}"
      method="GET"
      class="book-filter-form category-filter-form">

    {{-- ردیف اول --}}
    <div class="filter-top-row">

        <input type="text"
               name="search"
               placeholder="جستجوی عنوان یا نویسنده..."
               value="{{ request('search') }}">

        <select name="condition">
            <option value="">همه وضعیت‌ها</option>
            <option value="new" @selected(request('condition') == 'new')>نو</option>
            <option value="very_good" @selected(request('condition') == 'very_good')>بسیار خوب</option>
            <option value="good" @selected(request('condition') == 'good')>خوب</option>
            <option value="acceptable" @selected(request('condition') == 'acceptable')>قابل قبول</option>
        </select>

        <select name="sort">
            <option value="latest" @selected(request('sort', 'latest') == 'latest')>جدیدترین</option>
            <option value="oldest" @selected(request('sort') == 'oldest')>قدیمی‌ترین</option>
            <option value="cheapest" @selected(request('sort') == 'cheapest')>ارزان‌ترین</option>
            <option value="expensive" @selected(request('sort') == 'expensive')>گران‌ترین</option>
        </select>

    </div>

    {{-- ردیف دوم --}}
    <div class="filter-bottom-row">

        <input type="number"
               name="min_price"
               placeholder="حداقل قیمت"
               value="{{ request('min_price') }}">

        <input type="number"
               name="max_price"
               placeholder="حداکثر قیمت"
               value="{{ request('max_price') }}">

        <select name="province">
            <option value="">همه استان‌ها</option>
            @foreach(config('provinces', []) as $province)
                <option value="{{ $province }}" @selected(request('province') == $province)>
                    {{ $province }}
                </option>
            @endforeach
        </select>

        <div class="category-filter-actions">

    <button type="submit" class="filter-submit">
        اعمال فیلتر
    </button>

    <a href="{{ route('categories.show', ['slug' => $category->slug]) }}"
       class="filter-reset">
        پاک کردن فیلترها
    </a>

</div>

    </div>

</form>
    {{-- کتاب‌ها --}}
    <div class="all-books-grid">

        @forelse($books as $book)

            <div class="book-card">

                <div class="book-image">

                    @php
                        $image = $book->images
                            ->firstWhere('is_primary', true)
                            ?? $book->images->first();
                    @endphp

                    @if($image && $image->image)
                        <img src="{{ asset('storage/' . $image->image) }}"
                             alt="{{ $book->title }}">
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

        
@empty

    <div class="empty-books-message">
        

        <h3>کتابی در این دسته‌بندی پیدا نشد!</h3>

        <p>متأسفانه کتابی مطابق با جستجوی شما وجود ندارد.</p>

        <a href="{{ route('books.index') }}">
            مشاهده همه کتاب‌ها
        </a>
    </div>

@endforelse

    </div>

    <div class="seller-pagination books-pagination">
        @include('partials.pagination', ['paginator' => $books])
    </div>
</div>

@endsection

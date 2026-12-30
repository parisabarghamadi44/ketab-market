@extends('layouts.app')
 
@section('title','جزییات کتاب' )

@section('breadcrumb')
    @include('partials.breadcrumb', ['items' => [
        ['label' => 'کتاب‌های فروشگاه', 'url' => route('books.index')],
        ['label' => $book->title],
    ]])
@endsection

@section('content')

<div class="book-details-container">

    <div class="book-details-card">

    <div class="book-gallery">

    @php
        // دریافت تصاویر کتاب و قرار دادن تصویر اصلی در ابتدا
        $bookImages = $book->images
            ->sortByDesc('is_primary')
            ->values();

        // پشتیبانی از تصاویر کتاب‌های قدیمی
        if ($bookImages->isEmpty() && $book->image) {
            $bookImages = collect([
                (object) [
                    'image' => $book->image,
                    'is_primary' => true
                ]
            ]);
        }
    @endphp

    @if($bookImages->isNotEmpty())

        {{-- تصویر بزرگ --}}
        <div class="main-book-image">

            <img
                id="mainBookImage"
                src="{{ asset('storage/' . $bookImages->first()->image) }}"
                alt="{{ $book->title }}"
            >

        </div>

        {{-- تصاویر کوچک --}}
        @if($bookImages->count() > 1)

            <div class="book-thumbnails">

                @foreach($bookImages as $image)

                    <img
                        src="{{ asset('storage/' . $image->image) }}"
                        alt="{{ $book->title }}"
                        class="thumbnail {{ $loop->first ? 'active' : '' }}"
                        onclick="changeBookImage(this)"
                    >

                @endforeach

            </div>

        @endif

    @else

        <div class="no-image">
            تصویر کتاب موجود نیست
        </div>

    @endif

</div>


        <div class="book-details-info">
            <div class="book-title-row">
            <h2>{{ $book->title }}</h2>
            </div>
            
            <p>
                <strong>نویسنده:</strong>
                {{ $book->author }}
            </p>

            <p>
                <strong>ناشر:</strong>
                {{ $book->publisher ?? 'ثبت نشده' }}
            </p>

            <p>
                <strong>شابک:</strong>
                {{ $book->isbn ?? 'ثبت نشده' }}
            </p>

            <p>
                <strong>دسته‌بندی:</strong>
                {{ $book->category->name ?? 'بدون دسته‌بندی' }}
            </p>

            <p class="book-condition-row">
                <strong>وضعیت کتاب:</strong>
                @include('partials.condition-badge', ['condition' => $book->condition])
            </p>

            @if($book->province)
                <p class="book-province-row">
                    <strong>استان:</strong>
                    <span class="province-badge">
                        <i class="fa-solid fa-location-dot"></i>
                        {{ $book->province }}
                    </span>
                </p>
            @endif

            <h2 class="book-price"> قیمت
                {{ fa_num(number_format($book->price)) }}
                تومان
            </h2>

            <div class="book-description">
                <h3>توضیحات کتاب</h3>

                <p>
                    {{ $book->description ?? 'توضیحاتی ثبت نشده است.' }}
                </p>
            </div>
            <div class="book-description">
            @php
            $isFavorite = auth()->check() &&
            auth()->user()->favorites()
            ->where('books.id', $book->id)
            ->exists();
            @endphp

            <form action="{{ route('favorites.toggle', $book->id) }}"
            method="POST"
            style="display:inline;">

            @csrf

            <button type="submit"
            class="favorite-heart {{ $isFavorite ? 'active' : '' }}">
            {{ $isFavorite ? '❤️ حذف از علاقه مندی ها' : '♡ افزودن به علاقه مندی ها' }}</button>
            </form>
            </div>
        <div class="book-seller">

        <strong>فروشنده:</strong>

        {{ $book->user->name ?? 'نامشخص' }}

        @if($book->user)
        <a
            href="{{ route('seller.profile', $book->user->id) }}"
            class="seller-profile-link">
            مشاهده پروفایل فروشنده
        </a>
        @endif
        
        </div>
        <div class="book-action-area">
        @if($book->is_available)

            @if(!auth()->check() || auth()->id() != $book->user_id)
                <form action="{{ route('cart.add', $book->id) }}" method="POST" class="add-to-cart-form">
                    @csrf
                    <button type="submit" class="add-to-cart-btn"> افزودن به سبد خرید</button>
                </form>
            @endif

        @else

            <p class="book-unavailable-text">این کتاب در حال حاضر موجود نیست.</p>

        @endif

            <a href="{{ route('home') }}" class="back-button"> بازگشت به صفحه اصلی</a>
        </div>

        </div>

    </div>

</div>

<script>
function changeBookImage(element) {

    const mainImage = document.getElementById('mainBookImage');

    mainImage.src = element.src;

    document.querySelectorAll('.thumbnail').forEach(image => {
        image.classList.remove('active');
    });

    element.classList.add('active');
}
</script>

@endsection


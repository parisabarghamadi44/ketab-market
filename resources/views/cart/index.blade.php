@extends('layouts.app')

@section('title', 'سبد خرید')

@section('breadcrumb')
    @include('partials.breadcrumb', ['items' => [
        ['label' => 'سبد خرید'],
    ]])
@endsection

@section('content')

<div class="cart-container">

    <h2>سبد خرید</h2>

    {{-- پیام حذف کتاب توسط فروشنده --}}
    @if(session('cart_deleted'))
        <div class="toast toast-book-deleted">
            {{ session('cart_deleted') }}
        </div>
    @endif

    {{-- پیام خرید کتاب توسط شخص دیگر --}}
    @if(session('cart_sold'))
        <div class="toast toast-book-sold">
            {{ session('cart_sold') }}
        </div>
    @endif

    @forelse($books as $book)

        <div class="cart-book">

            <div class="cart-book-main">

                @php
                    $cartImage = $book->images->firstWhere('is_primary', true)
                        ?? $book->images->first();
                @endphp

                <div class="cart-book-thumb">
                    @if($cartImage && $cartImage->image)
                        <img src="{{ asset('storage/' . $cartImage->image) }}"
                             alt="{{ $book->title }}">
                    @else
                        <span class="cart-book-no-image">
                            <i class="fa-solid fa-book"></i>
                        </span>
                    @endif
                </div>

                <div class="cart-book-info">
                    <h3>{{ $book->title }}</h3>

                    @if($book->cart_status == 'deleted')

                        <div class="cart-book-status deleted">
                            <i class="fas fa-exclamation-circle"></i>
                            این کتاب توسط فروشنده حذف شده است و دیگر در دسترس نیست.
                        </div>

                    @elseif($book->cart_status == 'sold')

                        <div class="cart-book-status sold">
                            <i class="fas fa-times-circle"></i>
                            این کتاب توسط فرد دیگری خریداری شده است.
                        </div>

                    @elseif($book->cart_status == 'reserved')

                        <div class="cart-book-status reserved">
                            <i class="fas fa-clock"></i>
                            این کتاب رزرو شده و فعلاً در دسترس نیست.
                        </div>

                    @endif

                    <p>نویسنده: {{ $book->author }}</p>

                    <p>قیمت: {{ number_format($book->price) }} تومان</p>

                    <p>تعداد: ۱</p>
                </div>
            </div>

            <form action="{{ route('cart.remove', $book->id) }}" method="POST">

                @csrf
                @method('DELETE')

                <button class="remove" type="submit">حذف کتاب</button>

            </form>

        </div>

    @empty
        <div class="cart-container1">
            <p>سبد خرید شما خالی است.</p>
            <form action="{{ route('home') }}" method="GET">

                @csrf

                <button type="submit" class="checkout-button2">بازگشت به فروشگاه</button>

            </form>
        </div>
    @endforelse

    @if($books->isNotEmpty())

        <div class="cart-total">
            مبلغ کل: {{ number_format($total) }} تومان
        </div>

        <div class="cart-actions">
            <form action="{{ route('cart.checkout') }}" method="POST">

                @csrf

                <button type="submit" class="checkout-button">ثبت نهایی سفارش</button>

            </form>

            <form action="{{ route('cart.clear') }}" method="POST">

                @csrf
                @method('DELETE')

                <button class="clear" type="submit">خالی کردن سبد خرید</button>

            </form>

            <form action="{{ route('home') }}" method="GET">

                @csrf

                <button type="submit" class="checkout-button checkout-button-ghost">بازگشت به فروشگاه</button>

            </form>
        </div>

    @endif

</div>

{{-- پیام خطای ثبت سفارش --}}
@if(session('cart_error'))
    <div class="toast toast-error">
        {{ session('cart_error') }}
    </div>
@endif

@endsection

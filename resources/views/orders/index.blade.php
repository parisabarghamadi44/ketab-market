@extends('layouts.app')

@section('title', 'پیگیری سفارشات')

@section('breadcrumb')
    @include('partials.breadcrumb', ['items' => [
        ['label' => 'پیگیری سفارشات'],
    ]])
@endsection

@section('content')

<div class="orders-container">

    <h2>پیگیری سفارشات</h2>

    @php
        $itemStatuses = [
            'pending' => 'در انتظار بررسی',
            'processing' => 'در حال آماده‌سازی',
            'shipped' => 'ارسال شده',
            'cancelled' => 'لغو شده',
        ];
    @endphp

    @forelse($orders as $order)

        <div class="order-card">

            {{-- سربرگ سفارش --}}

            <div class="order-header">

                {{-- شماره سفارش سمت راست --}}

                <h3>
                    سفارش شماره  {{ $order->id }}
                </h3>

                {{-- وضعیت پرداخت سمت چپ --}}

                <div class="payment-status">

                    @if($order->status === 'cancelled')

                        <span class="payment-error">
                            وضعیت پرداخت: لغو شده
                        </span>

                    @elseif($order->payment_status === 'paid')

                        <span class="payment-success">
                            وضعیت پرداخت: پرداخت شده
                        </span>

                    @elseif($order->payment_status === 'pending')

                        <span class="payment-pending">
                            وضعیت پرداخت: در انتظار پرداخت
                        </span>

                    @elseif($order->payment_status === 'failed')

                        <span class="payment-error">
                            وضعیت پرداخت: ناموفق
                        </span>

                    @elseif($order->payment_status === 'cancelled')

                        <span class="payment-error">
                            وضعیت پرداخت: لغو شده
                        </span>

                    @elseif($order->payment_status === 'expired')

                        <span class="payment-error">
                            وضعیت پرداخت: منقضی شده
                        </span>

                    @else

                        <span class="payment-pending">
                            وضعیت پرداخت: نامشخص
                        </span>

                    @endif

                </div>

            </div>

            {{-- عنوان کتاب‌ها --}}

            <h4>کتاب‌های سفارش</h4>

            {{-- نمایش کتاب‌ها --}}

            @foreach($order->items as $item)

                @php

                    $status = $order->status === 'cancelled'
                        ? 'cancelled'
                        : $item->status;

                    $statusClass = [
                        'pending' => 'status-pending',
                        'processing' => 'status-processing',
                        'shipped' => 'status-shipped',
                        'cancelled' => 'status-cancelled',
                    ][$status] ?? 'status-pending';

                @endphp

                <div class="order-book">

                    {{-- نام کتاب --}}

                    <span class="book-title1">

                        @if($item->book)

                            {{ $item->book->title }}

                        @else

                            کتاب حذف شده است

                        @endif

                    </span>

                    {{-- تعداد کتاب --}}

                    <span class="book-quantity">
                        تعداد:
                        {{ $item->quantity }}
                    </span>

                    {{-- قیمت کتاب --}}

                    <span >
                        قیمت:
                        {{ number_format($item->price) }}
                        تومان
                    </span>

                    {{-- وضعیت هر کتاب --}}

                    <span class="order-status {{ $statusClass }}">

                        وضعیت سفارش:
                        {{ $itemStatuses[$status] ?? 'نامشخص' }}

                    </span>

                </div>

            @endforeach

            {{-- مشاهده جزئیات سفارش --}}

            <a href="{{ route('orders.show', $order->id) }}"
               class="order-details-btn">

                مشاهده جزئیات سفارش

            </a>

        </div>

    @empty

        <div class="empty-orders">
            <h3>هنوز سفارشی ثبت نکرده‌اید</h3>
            <p>پس از ثبت سفارش، اطلاعات آن در این قسمت نمایش داده می‌شود.</p>
        </div>

    @endforelse

    {{-- بازگشت به فروشگاه --}}

    <div class="orders-container1">

        <a href="{{ route('home') }}">
            بازگشت به فروشگاه
        </a>

    </div>

</div>

@endsection
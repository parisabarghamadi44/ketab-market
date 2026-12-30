@extends('layouts.app')
@section('title', 'مدیریت سفارش کتاب های من')
@section('breadcrumb')
    @include('partials.breadcrumb', ['items' => [
        ['label' => 'پنل کاربری فروشنده', 'url' => route('seller.dashboard')],
        ['label' => 'سبد فروش'],
    ]])
@endsection

@section('content')

<div class="seller-orders-page">
    <div class="orders-wrapper">

        <div class="orders-header">
            <h2>سبد فروش</h2>
        </div>

        {{-- آمار فروش --}}
        <div class="seller-stats">

            <div class="seller-stat-card">
                <span>تعداد سفارش‌ها</span>
                <h3>{{ number_format($totalOrders) }}</h3>
            </div>

            <div class="seller-stat-card">
                <span>تعداد کتاب‌های فروخته‌شده</span>
                <h3>{{ number_format($totalBooksSold) }}</h3>
            </div>

            <div class="seller-stat-card">
                <span>مجموع مبلغ فروش</span>
                <h3>
                    {{ number_format($totalSales) }}
                    <small>تومان</small>
                </h3>
            </div>

        </div>

        {{-- جستجو و فیلتر --}}
        <form action="{{ route('seller.orders.index') }}"
              method="GET"
              class="order-filter-form">

            <input
                type="text"
                name="search"
                placeholder="جستجو بر اساس نام کتاب..."
                value="{{ request('search') }}">

            <select name="status">
                <option value="">همه وضعیت‌ها</option>

                <option value="pending" @selected(request('status') == 'pending')>
                    در انتظار بررسی
                </option>

                <option value="processing" @selected(request('status') == 'processing')>
                    در حال آماده‌سازی
                </option>

                <option value="shipped" @selected(request('status') == 'shipped')>
                    ارسال شده
                </option>
            </select>

            <button type="submit">
                <i class="fas fa-search"></i>
                جستجو</button>

            <a href="{{ route('seller.orders.index') }}" class="filter-reset"> پاک کردن فیلتر</a>
        </form>

        @if($orderItems->isEmpty())

            <div class="empty-orders">
                <h3>هنوز سفارش پرداخت‌شده‌ای ندارید</h3>
                <p>
                    سفارش‌های مشتریان پس از پرداخت موفق
                    در این قسمت نمایش داده می‌شوند.
                </p>
            </div>

        @else

            @foreach($orderItems as $orderId => $items)

                @php
                    $firstItem = $items->first();
                    $order = $firstItem->order;
                    $buyer = $order->user ?? null;
                    $recipientAddress = collect([
                        $order->province ?? null,
                        $order->city ?? null,
                        $order->address ?? null,
                    ])->filter()->implode('، ');
                    $sellerShipment = $order->shipments
                        ? $order->shipments->firstWhere('seller_id', auth()->id())
                        : null;
                @endphp

                <div class="order-card">

                    {{-- سربرگ سفارش --}}
                    <div class="order-card-header">
                            <span class="order-number">
                                سفارش شماره {{ $orderId }}
                            </span>
                        <div class="order-header-right">
                            <span class="order-date">
                                تاریخ ثبت سفارش:
                                {{ $firstItem->order->created_at->format('Y/m/d H:i') }}
                            </span>

                        </div>

                        <div class="payment-status">
                            <span class="status-badge status-completed">
                                <i class="fas fa-check-circle"></i>
                                پرداخت موفق
                            </span>
                        </div>

                    </div>

                    {{-- اطلاعات خریدار --}}
                    <div class="buyer-contact-info">

                        <h3>اطلاعات خریدار</h3>

                        <div class="buyer-info-grid">

                            <p>
                                نام خریدار:
                                <strong>{{ $buyer->name ?? 'ثبت نشده' }}</strong>
                            </p>

                            <p>
                                شماره تماس:
                                <strong>{{ $buyer->phone ?? 'ثبت نشده' }}</strong>
                            </p>

                        </div>

                    </div>

                    {{-- اطلاعات تحویل گیرنده --}}
                    <div class="buyer-contact-info recipient-contact-info">

                        <h3>اطلاعات تحویل گیرنده</h3>

                        <div class="buyer-info-grid">

                            <p>
                                نام تحویل گیرنده:
                                <strong>{{ $order->recipient_name ?: 'ثبت نشده' }}</strong>
                            </p>

                            <p>
                                شماره تماس تحویل گیرنده:
                                <strong>{{ $order->recipient_phone ?: 'ثبت نشده' }}</strong>
                            </p>

                            <p>
                                نشانی تحویل گیرنده:
                                <strong>{{ $recipientAddress ?: 'ثبت نشده' }}</strong>
                            </p>

                            <p>
                                کد پستی:
                                <strong>{{ $order->postal_code ?: 'ثبت نشده' }}</strong>
                            </p>

                        </div>

                    </div>

                    {{-- کتاب‌های سفارش --}}
                    @foreach($items as $item)

                        @if($item->book)

                            @php
                                $trackingErrorKey = 'tracking_code_' . $item->id;

                                $hasTrackingError = $errors->sellerOrder->has($trackingErrorKey)
                                    || $errors->sellerOrder->has('tracking_code');

                                $hasStatusError = $errors->sellerOrder->has('status');

                                $isLocked = $item->status === 'shipped'
                                    && !empty($item->tracking_code);
                            @endphp

                            <div class="order-book">

                                {{-- تصویر و مشخصات کتاب --}}
                                <div class="order-book-info">

                                    <div class="order-book-image-wrapper">

                                        @php
                                            $bookImage = $item->book->images
                                                ->firstWhere('is_primary', true)
                                                ?? $item->book->images->first();
                                        @endphp

                                        @if($bookImage && $bookImage->image)

                                            <img
                                                src="{{ asset('storage/' . $bookImage->image) }}"
                                                alt="{{ $item->book->title }}"
                                                class="order-book-image1">

                                        @else

                                            <div class="no-book-image">
                                                بدون تصویر
                                            </div>

                                        @endif

                                    </div>

                                    <div class="order-book-details">

                                        <h5>
                                            {{ $item->book->title ?? 'کتاب حذف شده است' }}
                                        </h5>

                                        <p>
                                            تعداد:
                                            <strong>{{ $item->quantity }}</strong>
                                        </p>

                                        <p>
                                            قیمت هر کتاب:
                                            <strong>
                                                {{ number_format($item->price) }}
                                                تومان
                                            </strong>
                                        </p>

                                        <p class="status-row">

                                            <span class="status-label">
                                                وضعیت فعلی:
                                            </span>

                                            @switch($item->status)

                                                @case('pending')
                                                    <span class="status-badge status-pending">
                                                        در انتظار بررسی
                                                    </span>
                                                    @break

                                                @case('processing')
                                                    <span class="status-badge status-processing">
                                                        در حال آماده‌سازی
                                                    </span>
                                                    @break

                                                @case('shipped')
                                                    <span class="status-badge status-shipped">
                                                        ارسال شده
                                                    </span>
                                                    @break

                                                @default
                                                    <span class="status-badge">
                                                        نامشخص
                                                    </span>

                                            @endswitch

                                        </p>

                                    </div>

                                </div>

                                {{-- فرم کد رهگیری و تغییر وضعیت --}}
                                <div class="order-book-management">
                                    @if($isLocked)

                                        <div class="order-form">

                                            <div class="tracking-field">

                                                <label>
                                                    کد رهگیری مرسوله:
                                                </label>

                                                <input
                                                    type="text"
                                                    value="{{ $item->tracking_code }}"
                                                    class="tracking-input"
                                                    readonly>

                                            </div>

                                            <div class="locked-order-message">
                                                این سفارش ارسال شده و امکان تغییر
                                                کد رهگیری یا وضعیت آن وجود ندارد.
                                            </div>

                                        </div>

                                    @else

                                        <form
                                            action="{{ route('seller.orders.update', $item->id) }}"
                                            method="POST"
                                            class="order-form">

                                            @csrf
                                            @method('PATCH')

                                            <div class="tracking-field">

                                                <label for="tracking-{{ $item->id }}">
                                                    کد رهگیری مرسوله:
                                                </label>

                                                <input
                                                    type="text"
                                                    name="tracking_code"
                                                    id="tracking-{{ $item->id }}"
                                                    value="{{ $item->tracking_code ?? '' }}"
                                                    placeholder="کد رهگیری را وارد کنید"
                                                    class="tracking-input {{ $hasTrackingError ? 'tracking-invalid' : '' }}">

                                                @if($errors->sellerOrder->has($trackingErrorKey))
    <span class="tracking-error">
        {{ $errors->sellerOrder->first($trackingErrorKey) }}
    </span>
@elseif($errors->sellerOrder->has('tracking_code'))
    <span class="tracking-error">
        {{ $errors->sellerOrder->first('tracking_code') }}
    </span>
@endif

                                            </div>

                                            <div class="status-field">

                                                <label for="status-{{ $item->id }}">
                                                    تغییر وضعیت سفارش:
                                                </label>

                                                <select
                                                name="status"
                                                id="status-{{ $item->id }}"
                                                class="{{ $hasStatusError ? 'is-invalid' : '' }}">

                                                <option value="pending"
                                                    @selected($item->status == 'pending')>
                                                    در انتظار بررسی
                                                </option>

                                                <option value="processing"
                                                    @selected($item->status == 'processing')>
                                                    در حال آماده‌سازی
                                                </option>

                                                <option value="shipped"
                                                    @selected($item->status == 'shipped')>
                                                    ارسال شده
                                                </option>

                                            </select>

                                            @if($errors->sellerOrder->has('status'))
                                                <span class="tracking-error">
                                                    {{ $errors->sellerOrder->first('status') }}
                                                </span>
                                            @endif

                                            </div>

                                            <button type="submit">
                                                ذخیره وضعیت و کد رهگیری
                                            </button>

                                        </form>

                                    @endif

                                </div>

                            </div>

                        @endif

                    @endforeach

                    {{-- مجموع مبلغ سفارش --}}
                    @php
                        $sellerTotal = $items->sum(function ($item) {
                            return $item->price * $item->quantity;
                        });
                    @endphp

                    <div class="seller-order-total">

                        <div class="seller-total-line">
                            مبلغ کتاب‌های شما در این سفارش:

                            <strong>
                                {{ number_format($sellerTotal) }}
                                تومان
                            </strong>
                        </div>

                        @if($sellerShipment)
                            <div class="seller-total-line seller-shipping-line">
                                هزینه پست این سفارش ({{ $sellerShipment->origin_province }} به {{ $sellerShipment->destination_province }}):

                                <strong>
                                    {{ number_format($sellerShipment->shipping_cost) }}
                                    تومان
                                </strong>
                            </div>
                        @endif

                    </div>

                </div>

            @endforeach

            <div class="seller-pagination books-pagination">
                @include('partials.pagination', ['paginator' => $orderItems])
            </div>

        @endif

    </div>
</div>

@endsection


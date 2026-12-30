@extends('admin.layouts.app')

@section('title', 'جزئیات سفارش')

@section('page-title', 'جزئیات سفارش')

@section('content')

@php
    $orderStatusClasses = [
        'pending' => 'is-warning',
        'processing' => 'is-info',
        'completed' => 'is-success',
        'cancelled' => 'is-muted',
    ];

    $paymentStatusClasses = [
        'pending' => 'is-warning',
        'paid' => 'is-success',
        'failed' => 'is-danger',
        'cancelled' => 'is-muted',
        'expired' => 'is-muted',
    ];

    $itemStatuses = [
        'pending' => 'در انتظار بررسی',
        'processing' => 'در حال آماده‌سازی',
        'shipped' => 'ارسال شده',
    ];
@endphp

<div class="users-page admin-detail-page">

    <div class="users-header">
        <div>
            <h3>سفارش شماره {{ $order->id }}</h3>
            <p>مشاهده اطلاعات کامل سفارش و کتاب‌های آن</p>
        </div>

        <div class="admin-detail-actions">
            <a href="{{ route('admin.orders.edit', $order) }}" class="admin-action-btn is-edit">
                ویرایش وضعیت
            </a>

            <a href="{{ route('admin.orders.index') }}" class="clear-filter-btn">
                بازگشت به لیست
            </a>
        </div>
    </div>

    <div class="admin-detail-card">
        <div class="admin-detail-grid">
            <div class="admin-detail-item">
                <span class="admin-detail-label">شماره سفارش</span>
                <strong class="admin-detail-value">#{{ $order->id }}</strong>
            </div>

            <div class="admin-detail-item">
                <span class="admin-detail-label">خریدار</span>
                <strong class="admin-detail-value">{{ $order->user?->name ?? 'کاربر نامشخص' }}</strong>
            </div>

            <div class="admin-detail-item">
                <span class="admin-detail-label">ایمیل خریدار</span>
                <strong class="admin-detail-value">{{ $order->user?->email ?? 'ثبت نشده' }}</strong>
            </div>

            <div class="admin-detail-item">
                <span class="admin-detail-label">شماره تماس خریدار</span>
                <strong class="admin-detail-value">{{ $order->user?->phone ?? 'ثبت نشده' }}</strong>
            </div>

            <div class="admin-detail-item">
                <span class="admin-detail-label">وضعیت سفارش</span>
                <strong class="admin-detail-value">
                    <span class="admin-status-badge {{ $orderStatusClasses[$order->status] ?? 'is-muted' }}">
                        {{ $orderStatuses[$order->status] ?? 'نامشخص' }}
                    </span>
                </strong>
            </div>

            <div class="admin-detail-item">
                <span class="admin-detail-label">وضعیت پرداخت</span>
                <strong class="admin-detail-value">
                    <span class="admin-status-badge {{ $paymentStatusClasses[$order->payment_status] ?? 'is-muted' }}">
                        {{ $paymentStatuses[$order->payment_status] ?? 'نامشخص' }}
                    </span>
                </strong>
            </div>

            <div class="admin-detail-item">
                <span class="admin-detail-label">تاریخ ثبت سفارش</span>
                <strong class="admin-detail-value">{{ $order->created_at?->format('Y/m/d H:i') }}</strong>
            </div>

            @php
                $adminBooksSubtotal = $order->items->sum(function ($item) {
                    return (float) $item->price * (int) $item->quantity;
                });
            @endphp

            <div class="admin-detail-item">
                <span class="admin-detail-label">جمع کتاب‌ها</span>
                <strong class="admin-detail-value">
                    {{ number_format($adminBooksSubtotal) }}
                    تومان
                </strong>
            </div>

            <div class="admin-detail-item">
                <span class="admin-detail-label">هزینه پست</span>
                <strong class="admin-detail-value">
                    {{ number_format($order->shipping_cost) }}
                    تومان
                </strong>
            </div>

            <div class="admin-detail-item">
                <span class="admin-detail-label">مبلغ کل سفارش</span>
                <strong class="admin-detail-value">
                    {{ number_format($order->total_price) }}
                    تومان
                </strong>
            </div>

            @if($order->payment_ref_id)
                <div class="admin-detail-item">
                    <span class="admin-detail-label">کد پیگیری پرداخت</span>
                    <strong class="admin-detail-value">{{ $order->payment_ref_id }}</strong>
                </div>
            @endif

            @if($order->paid_at)
                <div class="admin-detail-item">
                    <span class="admin-detail-label">تاریخ پرداخت</span>
                    <strong class="admin-detail-value">{{ $order->paid_at?->format('Y/m/d H:i') }}</strong>
                </div>
            @endif
        </div>

        @if($order->user?->address)
            <div class="admin-detail-item admin-detail-description">
                <span class="admin-detail-label">نشانی خریدار:</span>

                <div class="admin-address-body">
                    <p class="admin-detail-text">{{ trim($order->user->address) }}</p>
                </div>

                @if($order->user->postal_code)
                    <p class="admin-detail-text admin-detail-postal">کد پستی: {{ trim($order->user->postal_code) }}</p>
                @endif
            </div>
        @endif
    </div>

    {{-- کتاب‌های سفارش --}}
    <div class="admin-section-card">
        <h3 class="admin-section-title">کتاب‌های این سفارش</h3>

        @if($order->items->isEmpty())
            <p class="admin-empty-text">کتابی در این سفارش ثبت نشده است.</p>
        @else
            <div class="admin-table-scroll">
                <table class="users-table admin-table">
                    <thead>
                        <tr>
                            <th>تصویر</th>
                            <th>عنوان کتاب</th>
                            <th>نویسنده</th>
                            <th>تعداد</th>
                            <th>قیمت واحد</th>
                            <th>جمع ردیف</th>
                            <th>وضعیت ارسال</th>
                            <th>کد رهگیری</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($order->items as $item)
                            @php
                                $bookImage = $item->book?->images?->firstWhere('is_primary', true)
                                    ?? $item->book?->images?->first();
                            @endphp

                            <tr>
                                <td>
                                    @if($bookImage && $bookImage->image)
                                        <img
                                            src="{{ asset('storage/' . $bookImage->image) }}"
                                            alt="{{ $item->book?->title }}"
                                            class="admin-table-image">
                                    @else
                                        <span class="admin-table-no-image">بدون تصویر</span>
                                    @endif
                                </td>

                                <td class="admin-cell-title">
                                    @if($item->book)
                                        <a href="{{ route('admin.books.show', $item->book) }}" class="admin-table-link">
                                            {{ $item->book->title }}
                                        </a>
                                    @else
                                        کتاب حذف شده است
                                    @endif
                                </td>

                                <td>{{ $item->book?->author ?? 'نامشخص' }}</td>

                                <td>{{ $item->quantity }}</td>

                                <td>{{ number_format($item->price) }} تومان</td>

                                <td class="admin-cell-price">
                                    {{ number_format($item->price * $item->quantity) }}
                                    <small>تومان</small>
                                </td>

                                <td>
                                    <span class="admin-status-badge {{ $item->status === 'shipped' ? 'is-success' : ($item->status === 'processing' ? 'is-info' : 'is-warning') }}">
                                        {{ $itemStatuses[$item->status] ?? 'نامشخص' }}
                                    </span>
                                </td>

                                <td>{{ $item->tracking_code ?: 'ثبت نشده' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    @if($order->shipments->isNotEmpty())
        <div class="admin-section-card">
            <h3 class="admin-section-title">هزینه پست به تفکیک فروشنده</h3>

            <div class="admin-table-scroll">
                <table class="users-table admin-table">
                    <thead>
                        <tr>
                            <th>فروشنده</th>
                            <th>مبدأ</th>
                            <th>مقصد</th>
                            <th>فاصله (کیلومتر)</th>
                            <th>هزینه پست</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($order->shipments as $shipment)
                            <tr>
                                <td>{{ $shipment->seller?->name ?? 'نامشخص' }}</td>
                                <td>{{ $shipment->origin_province }}</td>
                                <td>{{ $shipment->destination_province }}</td>
                                <td>{{ number_format((float) $shipment->distance_km, 1) }}</td>
                                <td class="admin-cell-price">
                                    {{ number_format($shipment->shipping_cost) }}
                                    <small>تومان</small>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

</div>

@endsection

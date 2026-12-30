@extends('admin.layouts.app')

@section('title', 'مدیریت سفارش‌ها')

@section('page-title', 'مدیریت سفارش‌ها')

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
@endphp

<div class="users-page admin-list-page">

    <div class="users-header">
        <div>
            <h3>مدیریت سفارش‌های فروشگاه</h3>
            <p>مشاهده و به‌روزرسانی وضعیت سفارش‌ها و پرداخت‌ها</p>
        </div>

        <div class="users-count">
            تعداد سفارش‌ها: {{ number_format($orders->total()) }}
        </div>
    </div>

    {{-- جستجو و فیلتر --}}
    <form action="{{ route('admin.orders.index') }}" method="GET" class="users-filter">
        <input
            type="text"
            name="search"
            placeholder="جستجوی شماره سفارش، نام یا ایمیل خریدار..."
            value="{{ request('search') }}">

        <select name="status">
            <option value="">همه وضعیت‌های سفارش</option>

            @foreach($orderStatuses as $value => $label)
                <option value="{{ $value }}" @selected(request('status') === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>

        <select name="payment_status">
            <option value="">همه وضعیت‌های پرداخت</option>

            @foreach($paymentStatuses as $value => $label)
                <option value="{{ $value }}" @selected(request('payment_status') === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>

        <button type="submit">جستجو</button>

        <a href="{{ route('admin.orders.index') }}" class="clear-filter-btn">
            پاک کردن فیلتر
        </a>
    </form>

    {{-- جدول سفارش‌ها --}}
    <div class="users-table-wrapper">
        <table class="users-table admin-table">
            <thead>
                <tr>
                    <th>شماره سفارش</th>
                    <th>خریدار</th>
                    <th>تعداد کتاب</th>
                    <th>مبلغ کل</th>
                    <th>وضعیت سفارش</th>
                    <th>وضعیت پرداخت</th>
                    <th>تاریخ ثبت</th>
                    <th>عملیات</th>
                </tr>
            </thead>

            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td class="admin-cell-title">#{{ $order->id }}</td>

                        <td>
                            <div class="admin-user-cell">
                                <strong>{{ $order->user?->name ?? 'کاربر نامشخص' }}</strong>
                                <small>{{ $order->user?->email ?? '' }}</small>
                            </div>
                        </td>

                        <td>{{ number_format($order->items_count) }}</td>

                        <td class="admin-cell-price">
                            {{ number_format($order->total_price) }}
                            <small>تومان</small>
                        </td>

                        <td>
                            <span class="admin-status-badge {{ $orderStatusClasses[$order->status] ?? 'is-muted' }}">
                                {{ $orderStatuses[$order->status] ?? 'نامشخص' }}
                            </span>
                        </td>

                        <td>
                            <span class="admin-status-badge {{ $paymentStatusClasses[$order->payment_status] ?? 'is-muted' }}">
                                {{ $paymentStatuses[$order->payment_status] ?? 'نامشخص' }}
                            </span>
                        </td>

                        <td>{{ $order->created_at?->format('Y/m/d H:i') }}</td>

                        <td>
                            <div class="admin-row-actions">
                                <a href="{{ route('admin.orders.show', $order) }}" class="admin-action-btn">
                                    مشاهده
                                </a>

                                <a href="{{ route('admin.orders.edit', $order) }}" class="admin-action-btn is-edit">
                                    ویرایش وضعیت
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-users">
                            سفارشی با این مشخصات پیدا نشد.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- صفحه‌بندی --}}
    <div class="admin-pagination">
        @include('partials.pagination', ['paginator' => $orders])
    </div>

</div>

@endsection

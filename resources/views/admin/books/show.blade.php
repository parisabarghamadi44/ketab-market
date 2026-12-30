@extends('admin.layouts.app')

@section('title', 'جزئیات کتاب')

@section('page-title', 'جزئیات کتاب')

@section('content')

@php
    $conditions = [
        'new' => 'نو',
        'very_good' => 'بسیار خوب',
        'good' => 'خوب',
        'acceptable' => 'قابل قبول',
    ];
@endphp

<div class="users-page admin-detail-page">

    <div class="users-header">
        <div>
            <h3>{{ $book->title }}</h3>
            <p>مشاهده اطلاعات کامل کتاب</p>
        </div>

        <div class="admin-detail-actions">
            <a href="{{ route('admin.books.edit', $book) }}" class="admin-action-btn is-edit">
                ویرایش کتاب
            </a>

            <a href="{{ route('admin.books.index') }}" class="clear-filter-btn">
                بازگشت به لیست
            </a>
        </div>
    </div>

    <div class="admin-detail-card">
        <div class="admin-book-gallery">
            @forelse($book->images as $image)
                <img
                    src="{{ asset('storage/' . $image->image) }}"
                    alt="{{ $book->title }}"
                    class="admin-book-gallery-image">
            @empty
                <div class="admin-book-no-image">تصویری برای این کتاب ثبت نشده است.</div>
            @endforelse
        </div>

        <div class="admin-detail-grid">
            <div class="admin-detail-item">
                <span class="admin-detail-label">عنوان کتاب</span>
                <strong class="admin-detail-value">{{ $book->title }}</strong>
            </div>

            <div class="admin-detail-item">
                <span class="admin-detail-label">نویسنده</span>
                <strong class="admin-detail-value">{{ $book->author }}</strong>
            </div>

            <div class="admin-detail-item">
                <span class="admin-detail-label">ناشر</span>
                <strong class="admin-detail-value">{{ $book->publisher ?? 'ثبت نشده' }}</strong>
            </div>

            <div class="admin-detail-item">
                <span class="admin-detail-label">شابک</span>
                <strong class="admin-detail-value">{{ $book->isbn ?? 'ثبت نشده' }}</strong>
            </div>

            <div class="admin-detail-item">
                <span class="admin-detail-label">دسته‌بندی</span>
                <strong class="admin-detail-value">{{ $book->category?->name ?? 'نامشخص' }}</strong>
            </div>

            <div class="admin-detail-item">
                <span class="admin-detail-label">فروشنده</span>
                <strong class="admin-detail-value">{{ $book->user?->name ?? 'نامشخص' }}</strong>
            </div>

            <div class="admin-detail-item">
                <span class="admin-detail-label">قیمت</span>
                <strong class="admin-detail-value">
                    {{ number_format($book->price) }}
                    تومان
                </strong>
            </div>

            <div class="admin-detail-item">
                <span class="admin-detail-label">وضعیت ظاهری</span>
                <strong class="admin-detail-value">
                    {{ $conditions[$book->condition] ?? 'نامشخص' }}
                </strong>
            </div>

            <div class="admin-detail-item">
                <span class="admin-detail-label">استان</span>
                <strong class="admin-detail-value">
                    {{ $book->province ?? 'ثبت نشده' }}
                </strong>
            </div>

            <div class="admin-detail-item">
                <span class="admin-detail-label">وضعیت موجودی</span>
                <strong class="admin-detail-value">
                    @if($book->is_available)
                        <span class="admin-status-badge is-success">موجود</span>
                    @else
                        <span class="admin-status-badge is-danger">ناموجود</span>
                    @endif
                </strong>
            </div>

            <div class="admin-detail-item">
                <span class="admin-detail-label">تاریخ ثبت</span>
                <strong class="admin-detail-value">
                    {{ $book->created_at?->format('Y/m/d') }}
                </strong>
            </div>
        </div>

        <div class="admin-detail-item admin-detail-description">
            <span class="admin-detail-label">توضیحات</span>
            <p class="admin-detail-text">{{ $book->description ?: 'توضیحی ثبت نشده است.' }}</p>
        </div>
    </div>

    {{-- سفارش‌های مرتبط با این کتاب --}}
    <div class="admin-section-card">
        <h3 class="admin-section-title">سفارش‌های مرتبط با این کتاب</h3>

        @if($book->orderItems->isEmpty())
            <p class="admin-empty-text">این کتاب هنوز در هیچ سفارشی ثبت نشده است.</p>
        @else
            <div class="admin-table-scroll">
                <table class="users-table admin-table">
                    <thead>
                        <tr>
                            <th>شماره سفارش</th>
                            <th>خریدار</th>
                            <th>تعداد</th>
                            <th>قیمت</th>
                            <th>وضعیت ارسال</th>
                            <th>وضعیت پرداخت</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($book->orderItems as $item)
                            <tr>
                                <td>
                                    @if($item->order)
                                        <a href="{{ route('admin.orders.show', $item->order) }}" class="admin-table-link">
                                            سفارش #{{ $item->order->id }}
                                        </a>
                                    @else
                                        نامشخص
                                    @endif
                                </td>
                                <td>{{ $item->order?->user?->name ?? 'نامشخص' }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ number_format($item->price) }} تومان</td>
                                <td>
                                    <span class="admin-status-badge {{ $item->status === 'shipped' ? 'is-success' : ($item->status === 'processing' ? 'is-info' : 'is-warning') }}">
                                        {{ ['pending' => 'در انتظار بررسی', 'processing' => 'در حال آماده‌سازی', 'shipped' => 'ارسال شده'][$item->status] ?? 'نامشخص' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="admin-status-badge {{ $item->order?->payment_status === 'paid' ? 'is-success' : 'is-warning' }}">
                                        {{ ['paid' => 'پرداخت موفق', 'pending' => 'در انتظار پرداخت', 'failed' => 'ناموفق', 'cancelled' => 'لغو شده', 'expired' => 'منقضی شده'][$item->order?->payment_status] ?? 'نامشخص' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>

@endsection

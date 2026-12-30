@extends('admin.layouts.app')

@section('title', 'ویرایش سفارش')

@section('page-title', 'ویرایش سفارش')

@section('content')

<div class="users-page admin-form-page">

    <div class="users-header">
        <div>
            <h3>ویرایش وضعیت سفارش #{{ $order->id }}</h3>
            <p>وضعیت سفارش و وضعیت پرداخت را تغییر دهید.</p>
        </div>

        <a href="{{ route('admin.orders.show', $order) }}" class="clear-filter-btn">
            بازگشت به جزئیات سفارش
        </a>
    </div>

    <div class="admin-form-card">
        <div class="admin-order-summary">
            <div>
                <span>خریدار</span>
                <strong>{{ $order->user?->name ?? 'کاربر نامشخص' }}</strong>
            </div>

            <div>
                <span>تعداد کتاب</span>
                <strong>{{ number_format($order->items->sum('quantity')) }}</strong>
            </div>

            <div>
                <span>مبلغ کل</span>
                <strong>{{ number_format($order->total_price) }} تومان</strong>
            </div>

            <div>
                <span>تاریخ ثبت</span>
                <strong>{{ $order->created_at?->format('Y/m/d H:i') }}</strong>
            </div>
        </div>

        <form action="{{ route('admin.orders.update', $order) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="admin-form-grid">
                <div class="admin-form-group">
                    <label for="status">وضعیت سفارش *</label>
                    <select
                        id="status"
                        name="status"
                        class="{{ $errors->has('status') ? 'is-invalid' : '' }}">
                        @foreach($orderStatuses as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $order->status) === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                    @error('status')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="payment_status">وضعیت پرداخت *</label>
                    <select
                        id="payment_status"
                        name="payment_status"
                        class="{{ $errors->has('payment_status') ? 'is-invalid' : '' }}">
                        @foreach($paymentStatuses as $value => $label)
                            <option value="{{ $value }}" @selected(old('payment_status', $order->payment_status) === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                    @error('payment_status')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="admin-form-actions">
                <button type="submit" class="admin-submit-btn">
                    ذخیره تغییرات
                </button>

                <a href="{{ route('admin.orders.show', $order) }}" class="clear-filter-btn">
                    انصراف
                </a>
            </div>
        </form>
    </div>

</div>

@endsection

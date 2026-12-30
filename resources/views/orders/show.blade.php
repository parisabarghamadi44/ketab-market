@extends('layouts.app')

@section('title', 'جزئیات سفارش')

@section('content')

@php
    $shippingSaved = filled($order->recipient_name)
        && filled($order->recipient_phone)
        && filled($order->province)
        && filled($order->city)
        && filled($order->address)
        && filled($order->postal_code);

    $booksSubtotal = $order->items->sum(function ($item) {
        return (float) $item->price * (int) $item->quantity;
    });
@endphp

<div class="order-details">

    <h2>جزئیات سفارش</h2>

    {{-- پیام‌های موفقیت و خطا --}}

    {{-- اطلاعات کلی سفارش --}}
    <div class="order-info">

        <p>شماره سفارش: {{ $order->id }}</p>

        <p>
            تاریخ ثبت سفارش:
            {{ $order->created_at->format('Y/m/d H:i') }}
        </p>

        @php
            $paymentStatuses = [
                'pending' => 'در انتظار پرداخت',
                'paid' => 'پرداخت شده',
                'failed' => 'پرداخت ناموفق',
                'cancelled' => 'لغو شده',
                'expired' => 'منقضی شده',
            ];
        @endphp

        @if($order->status === 'cancelled')
            <p class="payment-error">
                وضعیت پرداخت: لغو شده
            </p>
        @else
            <p>
                وضعیت پرداخت:
                {{ $paymentStatuses[$order->payment_status] ?? 'نامشخص' }}
            </p>
        @endif

        @if($order->payment_status === 'paid' && $order->status !== 'cancelled')

            <p>
                شماره پیگیری پرداخت:
                {{ $order->payment_ref_id }}
            </p>

            @if($order->paid_at)
                <p>
                    تاریخ پرداخت:
                    {{ $order->paid_at->format('Y/m/d H:i') }}
                </p>
            @endif

        @endif

    </div>

    {{-- کتاب‌های سفارش --}}
    <h2>کتاب‌های سفارش</h2>

    @foreach($order->items as $item)

        <div class="order-book">

            
            {{-- تصویر و مشخصات کتاب --}}
            @if($item->book)

                @php
                    $bookImage = $item->book->images
                        ->firstWhere('is_primary', true)
                        ?? $item->book->images->first();
                @endphp

                @if($bookImage && $bookImage->image)

                    <img
                        src="{{ asset('storage/' . $bookImage->image) }}"
                        alt="{{ $item->book->title }}"
                        class="order-book-image">

                @else

                    <div class="book-no-image">
                        تصویر موجود نیست
                    </div>

                @endif

                <div class="order-book-meta">
                    <h4 title="{{ $item->book->title }}">{{ $item->book->title }}</h4>

                    <p title="{{ $item->book->author }}">
                        نویسنده:
                        {{ $item->book->author }}
                    </p>
                </div>

            @else

                <p>کتاب حذف شده است.</p>

            @endif
            {{-- وضعیت سفارش --}}
            <div class="item-status">

                @php
                    $itemDisplayStatus = $order->status === 'cancelled'
                        ? 'cancelled'
                        : $item->status;
                @endphp

                <p>
                    وضعیت سفارش:

                    @switch($itemDisplayStatus)

                        @case('pending')
                            <span class="status-pending">در انتظار بررسی</span>
                            @break

                        @case('processing')
                            <span class="status-processing">در حال آماده‌سازی</span>
                            @break

                        @case('shipped')
                            <span class="status-shipped">ارسال شده</span>
                            @break

                        @case('cancelled')
                            <span class="status-cancelled">لغو شده</span>
                            @break

                        @default
                            <span>نامشخص</span>

                    @endswitch
                </p>

            </div>

            {{-- کد رهگیری --}}
            @if($item->tracking_code)

                <div class="tracking-info">

                    <p>
                        کد رهگیری مرسوله:
                        <span>{{ $item->tracking_code }}</span>
                    </p>

                </div>

            @endif

            {{-- قیمت و تعداد --}}
            <div class="order-book-price">

                <p>تعداد: {{ $item->quantity }}</p>

                <p>
                    قیمت واحد:
                    {{ number_format($item->price) }} تومان
                </p>

                <p>
                    قیمت کل:
                    {{ number_format($item->price * $item->quantity) }} تومان
                </p>

            </div>

        </div>

    @endforeach

    {{-- اطلاعات تحویل گیرنده --}}
    <h2 class="order-shipping-title">اطلاعات تحویل گیرنده</h2>

    <div class="order-shipping-card">
        @if($order->payment_status === 'paid' || $order->status === 'cancelled')

            <div class="order-shipping-grid order-shipping-view">
                <div class="order-shipping-field">
                    <label>نام تحویل گیرنده</label>
                    <span>{{ $order->recipient_name ?: 'ثبت نشده' }}</span>
                </div>

                <div class="order-shipping-field">
                    <label>شماره تماس تحویل گیرنده</label>
                    <span>{{ $order->recipient_phone ?: 'ثبت نشده' }}</span>
                </div>

                <div class="order-shipping-field">
                    <label>استان</label>
                    <span>{{ $order->province ?: 'ثبت نشده' }}</span>
                </div>

                <div class="order-shipping-field">
                    <label>شهر</label>
                    <span>{{ $order->city ?: 'ثبت نشده' }}</span>
                </div>

                <div class="order-shipping-field">
                    <label>آدرس کامل</label>
                    <span>{{ $order->address ?: 'ثبت نشده' }}</span>
                </div>

                <div class="order-shipping-field">
                    <label>کد پستی</label>
                    <span>{{ $order->postal_code ?: 'ثبت نشده' }}</span>
                </div>
            </div>

            <p class="order-shipping-locked-note">
                @if($order->status === 'cancelled')
                    این سفارش لغو شده و امکان ویرایش اطلاعات تحویل گیرنده وجود ندارد.
                @else
                    پرداخت این سفارش انجام شده و امکان ویرایش اطلاعات تحویل گیرنده وجود ندارد.
                @endif
            </p>

        @else

        <form action="{{ route('orders.shipping.update', $order->id) }}"
              method="POST"
              class="order-shipping-form"
              autocomplete="off"
              onsubmit="return submitShippingForm(event)">

            @csrf

            <div class="order-shipping-grid">
                <div class="order-shipping-field">
                    <label for="ship_f1">نام تحویل گیرنده *</label>
                    <input
                        type="text"
                        id="ship_f1"
                        autocomplete="off"
                        data-form-type="other"
                        value="{{ old('recipient_name', $order->recipient_name) }}"
                        class="{{ $errors->shipping->has('recipient_name') ? 'is-invalid' : '' }}">

                    @if($errors->shipping->has('recipient_name'))
                        <small class="field-error">
                            {{ $errors->shipping->first('recipient_name') }}
                        </small>
                    @endif
                </div>

                <div class="order-shipping-field">
                    <label for="ship_f2">شماره تماس تحویل گیرنده *</label>
                    <input
                        type="text"
                        id="ship_f2"
                        autocomplete="off"
                        data-form-type="other"
                        value="{{ old('recipient_phone', $order->recipient_phone) }}"
                        class="{{ $errors->shipping->has('recipient_phone') ? 'is-invalid' : '' }}">

                    @if($errors->shipping->has('recipient_phone'))
                        <small class="field-error">
                            {{ $errors->shipping->first('recipient_phone') }}
                        </small>
                    @endif
                </div>

                <div class="order-shipping-field">
                    <label for="ship_f3">استان *</label>
                    <select
                        id="ship_f3"
                        autocomplete="off"
                        data-form-type="other"
                        class="{{ $errors->shipping->has('province') ? 'is-invalid' : '' }}">
                        <option value="" disabled @selected(!old('province', $order->province))>انتخاب استان ...</option>
                        @foreach(config('provinces', []) as $province)
                            <option value="{{ $province }}" @selected(old('province', $order->province) == $province)>
                                {{ $province }}
                            </option>
                        @endforeach
                    </select>

                    @if($errors->shipping->has('province'))
                        <small class="field-error">
                            {{ $errors->shipping->first('province') }}
                        </small>
                    @endif
                </div>

                <div class="order-shipping-field">
                    <label for="ship_f4">شهر *</label>
                    <input
                        type="text"
                        id="ship_f4"
                        autocomplete="off"
                        data-form-type="other"
                        value="{{ old('city', $order->city) }}"
                        class="{{ $errors->shipping->has('city') ? 'is-invalid' : '' }}">

                    @if($errors->shipping->has('city'))
                        <small class="field-error">
                            {{ $errors->shipping->first('city') }}
                        </small>
                    @endif
                </div>

                <div class="order-shipping-field">
                    <label for="ship_f5">آدرس کامل *</label>
                    <textarea
                        id="ship_f5"
                        rows="3"
                        autocomplete="off"
                        data-form-type="other"
                        class="{{ $errors->shipping->has('address') ? 'is-invalid' : '' }}">{{ old('address', $order->address) }}</textarea>

                    @if($errors->shipping->has('address'))
                        <small class="field-error">
                            {{ $errors->shipping->first('address') }}
                        </small>
                    @endif
                </div>

                <div class="order-shipping-field">
                    <label for="ship_f6">کد پستی *</label>
                    <input
                        type="text"
                        id="ship_f6"
                        maxlength="10"
                        autocomplete="off"
                        data-form-type="other"
                        value="{{ old('postal_code', $order->postal_code) }}"
                        class="{{ $errors->shipping->has('postal_code') ? 'is-invalid' : '' }}">

                    @if($errors->shipping->has('postal_code'))
                        <small class="field-error">
                            {{ $errors->shipping->first('postal_code') }}
                        </small>
                    @endif
                </div>
            </div>

            <button type="submit" class="order-shipping-submit">
                ذخیره اطلاعات
            </button>
        </form>

        @endif
    </div>

    {{-- هزینه پست (به تفکیک فروشنده) --}}
    @if($order->shipments->isNotEmpty())
        <h2 class="order-shipping-costs-heading">هزینه پست</h2>

        <div class="order-shipping-costs-card">
            @foreach($order->shipments as $shipment)
                <div class="order-shipping-cost-row">
                    <span>
                        ارسال از {{ $shipment->origin_province }} به {{ $shipment->destination_province }}
                        @if($shipment->seller)
                            <small>(فروشنده: {{ $shipment->seller->name }})</small>
                        @endif
                    </span>
                    <strong>{{ number_format($shipment->shipping_cost) }} تومان</strong>
                </div>
            @endforeach
        </div>
    @endif

    {{-- مبلغ نهایی --}}
    <div class="order-total-breakdown">
        <div class="order-total-row">
            <span>هزینه جمع کتاب‌ها:</span>
            <span>{{ number_format($booksSubtotal) }} تومان</span>
        </div>

        <div class="order-total-row">
            <span>هزینه پست:</span>
            <span>{{ number_format($order->shipping_cost) }} تومان</span>
        </div>

        <h2 class="order-final-total">
            مبلغ نهایی سفارش:
            {{ number_format($order->total_price) }} تومان
        </h2>
    </div>

    {{-- دکمه پرداخت --}}
    @if($order->payment_status !== 'paid' &&
        $order->status !== 'cancelled')

        <div class="order-payment-section">

@if($order->payment_status === 'failed')

                <p class="payment-error">
                    پرداخت قبلی ناموفق بوده است.
                    می‌توانید دوباره تلاش کنید.
                </p>

            @elseif($order->payment_status === 'expired')

                <p class="payment-error">
                    مهلت پرداخت این سفارش به پایان رسیده است.
                </p>

            @else

                <p>
                    برای تکمیل سفارش، پرداخت خود را انجام دهید.
                </p>

            @endif

            <form
                action="{{ route('payment.pay', $order->id) }}"
                method="POST"
                onsubmit="return checkShippingSaved(event)">

                @csrf

                <button type="submit" class="btn" @disabled($order->payment_status === 'expired')>
                    پرداخت سفارش
                </button>

            </form>

            {{-- دکمه لغو سفارش (زیر دکمه پرداخت) --}}
            <form
                action="{{ route('orders.cancel', $order->id) }}"
                method="POST"
                class="cancel-order-form"
                id="cancelOrderForm">

                @csrf
                @method('DELETE')

                <button
                    type="button"
                    class="btn-cancel-order"
                    onclick="openCancelPopup()">

                    لغو سفارش

                </button>

            </form>

        </div>

    @elseif($order->status === 'cancelled' && $order->paid_at)

        <div class="payment-refund1">
            مبلغ این سفارش تا حداکثر ۷۲ ساعت آینده به حساب شما بازگردانده می‌شود.
        </div>

    @elseif($order->payment_status === 'paid' && $order->status !== 'cancelled')

        <div class="payment-success1">
            پرداخت این سفارش با موفقیت انجام شده است.
        </div>

    @endif

    {{-- بازگشت به سفارش‌ها --}}
    <a href="{{ route('my-orders') }}">
        بازگشت به پیگیری سفارشات
    </a>

</div>

{{-- پاپ‌آپ تأیید لغو سفارش --}}
<div id="cancelOrderPopup" class="custom-popup">

    <div class="popup-content">

        

        <h3 >!  آیا از لغو این سفارش مطمئن هستید؟ </h3>

        <div class="popup-buttons">

            <button
                type="button"
                class="popup-confirm"
                onclick="confirmCancelOrder()">

                 لغو سفارش

            </button>

            <button
                type="button"
                class="popup-cancel"
                onclick="closeCancelPopup()">

                انصراف

            </button>

        </div>

    </div>

</div>
<script>

const shippingSaved = @json($shippingSaved);

function showShippingErrorToast() {
    document.querySelectorAll('.toast.toast-error').forEach(function(toast) {
        toast.remove();
    });

    const toast = document.createElement('div');
    toast.className = 'toast toast-error';
    toast.setAttribute('role', 'alert');
    toast.innerHTML =
        '<span class="toast-icon">!</span>' +
        '<span class="toast-text">لطفاً ابتدا اطلاعات تحویل گیرنده را تکمیل و ذخیره کنید.</span>';

    document.body.appendChild(toast);

    function hideToast() {
        toast.classList.add('is-hiding');
        setTimeout(function() {
            toast.remove();
        }, 360);
    }

    toast.addEventListener('click', function(e) {
        if (e.target === toast) {
            hideToast();
        }
    });

    setTimeout(hideToast, 5200);
}

function checkShippingSaved(event) {
    if (!shippingSaved) {
        event.preventDefault();
        showShippingErrorToast();
        return false;
    }

    return true;
}

async function submitShippingForm(event) {
    event.preventDefault();

    const form = event.target;

    const fieldIds = {
        recipient_name: 'ship_f1',
        recipient_phone: 'ship_f2',
        province: 'ship_f3',
        city: 'ship_f4',
        address: 'ship_f5',
        postal_code: 'ship_f6'
    };

    Object.keys(fieldIds).forEach(function(name) {
        const field = document.getElementById(fieldIds[name]);

        if (!field) {
            return;
        }

        field.classList.remove('is-invalid');

        const wrapper = field.closest('.order-shipping-field');
        const oldError = wrapper ? wrapper.querySelector('.field-error') : null;

        if (oldError) {
            oldError.remove();
        }
    });

    const payload = new FormData();
    const tokenInput = form.querySelector('input[name="_token"]');

    payload.append('_token', tokenInput ? tokenInput.value : '');

    Object.keys(fieldIds).forEach(function(name) {
        const field = document.getElementById(fieldIds[name]);
        payload.append(name, field ? field.value : '');
    });

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: payload,
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            redirect: 'manual'
        });

        if (response.status === 422) {
            const data = await response.json();
            const errors = data.errors || {};

            Object.keys(errors).forEach(function(name) {
                const field = document.getElementById(fieldIds[name]);

                if (!field) {
                    return;
                }

                field.classList.add('is-invalid');

                const wrapper = field.closest('.order-shipping-field');
                if (wrapper) {
                    const errorEl = document.createElement('small');
                    errorEl.className = 'field-error';
                    errorEl.textContent = errors[name][0];
                    wrapper.appendChild(errorEl);
                }
            });

            const firstInvalid = form.querySelector('.is-invalid');
            if (firstInvalid) {
                firstInvalid.focus();
            }

            return false;
        }

        // موفق: صفحه دوباره بارگذاری می‌شود تا اطلاعات ذخیره‌شده نمایش داده شود
        window.location.reload();
    } catch (error) {
        const toast = document.createElement('div');
        toast.className = 'toast toast-error';
        toast.setAttribute('role', 'alert');
        toast.innerHTML =
            '<span class="toast-icon">!</span>' +
            '<span class="toast-text">خطا در ذخیره اطلاعات. لطفاً دوباره تلاش کنید.</span>';
        document.body.appendChild(toast);
        setTimeout(function() {
            toast.remove();
        }, 5200);
    }

    return false;
}

function openCancelPopup() {
    document.getElementById('cancelOrderPopup')
        .classList.add('show');
}

function closeCancelPopup() {
    document.getElementById('cancelOrderPopup')
        .classList.remove('show');
}

function confirmCancelOrder() {
    document.getElementById('cancelOrderForm').submit();
}

// بستن پاپ‌آپ با کلیک بیرون آن
document.getElementById('cancelOrderPopup')
    .addEventListener('click', function(e) {

        if (e.target === this) {
            closeCancelPopup();
        }

    });

</script>

@endsection
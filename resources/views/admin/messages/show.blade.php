@extends('admin.layouts.app')

@section('title', 'جزئیات پیام')

@section('page-title', 'جزئیات پیام')

@section('content')

<div class="users-page admin-detail-page">

    <div class="users-header">
        <div>
            <h3>{{ $message->subject ?: 'پیام بدون موضوع' }}</h3>
            <p>متن کامل پیام دریافتی از {{ $message->name }}</p>
        </div>

        <div class="admin-detail-actions">
            <a href="{{ route('admin.messages.index') }}" class="clear-filter-btn">
                بازگشت به لیست
            </a>
        </div>
    </div>

    <div class="admin-detail-card">
        <div class="admin-detail-grid">
            <div class="admin-detail-item">
                <span class="admin-detail-label">نام فرستنده</span>
                <strong class="admin-detail-value">{{ $message->name }}</strong>
            </div>

            <div class="admin-detail-item">
                <span class="admin-detail-label">ایمیل فرستنده</span>
                <strong class="admin-detail-value">
                    <a href="mailto:{{ $message->email }}" class="admin-table-link">
                        {{ $message->email }}
                    </a>
                </strong>
            </div>

            <div class="admin-detail-item">
                <span class="admin-detail-label">موضوع</span>
                <strong class="admin-detail-value">{{ $message->subject ?: 'بدون موضوع' }}</strong>
            </div>

            <div class="admin-detail-item">
                <span class="admin-detail-label">تاریخ دریافت</span>
                <strong class="admin-detail-value">{{ $message->created_at?->format('Y/m/d H:i') }}</strong>
            </div>
        </div>

        <div class="admin-detail-item admin-detail-description">
            <span class="admin-detail-label">متن پیام</span>
            <div class="admin-message-body">
                {!! nl2br(e($message->message)) !!}
            </div>
        </div>

        <div class="admin-form-actions admin-message-actions">
            <form
                action="{{ route('admin.messages.destroy', $message) }}"
                method="POST"
                class="admin-delete-form">
                @csrf
                @method('DELETE')

                <button
                    type="button"
                    class="delete-user-btn"
                    data-admin-delete
                    data-delete-message="آیا از حذف این پیام مطمئن هستید؟"
                    data-delete-confirm="تأیید حذف پیام">
                    حذف پیام
                </button>
            </form>
        </div>
    </div>

</div>

@endsection

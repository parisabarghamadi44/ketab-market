@extends('admin.layouts.app')

@section('title', 'مدیریت پیام‌ها')

@section('page-title', 'پیام‌های دریافتی')

@section('content')

<div class="users-page admin-list-page">

    <div class="users-header">
        <div>
            <h3>پیام‌های دریافتی از کاربران</h3>
            <p>مشاهده و مدیریت پیام‌های فرم تماس با ما</p>
        </div>

        <div class="users-count">
            تعداد پیام‌ها: {{ number_format($messages->total()) }}
        </div>
    </div>

    {{-- جستجو --}}
    <form action="{{ route('admin.messages.index') }}" method="GET" class="users-filter">
        <input
            type="text"
            name="search"
            placeholder="جستجوی نام، ایمیل، موضوع یا متن پیام..."
            value="{{ request('search') }}">

        <button type="submit">جستجو</button>

        <a href="{{ route('admin.messages.index') }}" class="clear-filter-btn">
            پاک کردن فیلتر
        </a>
    </form>

    {{-- جدول پیام‌ها --}}
    <div class="users-table-wrapper">
        <table class="users-table admin-table">
            <thead>
                <tr>
                    <th>فرستنده</th>
                    <th>ایمیل</th>
                    <th>موضوع</th>
                    <th>خلاصه پیام</th>
                    <th>تاریخ دریافت</th>
                    <th>عملیات</th>
                </tr>
            </thead>

            <tbody>
                @forelse($messages as $message)
                    <tr>
                        <td class="admin-cell-title">{{ $message->name }}</td>

                        <td>
                            <a href="mailto:{{ $message->email }}" class="admin-table-link">
                                {{ $message->email }}
                            </a>
                        </td>

                        <td>{{ $message->subject ?: 'بدون موضوع' }}</td>

                        <td class="admin-cell-description">
                            {{ \Illuminate\Support\Str::limit($message->message, 70) }}
                        </td>

                        <td>{{ $message->created_at?->format('Y/m/d H:i') }}</td>

                        <td>
                            <div class="admin-row-actions">
                                <a href="{{ route('admin.messages.show', $message) }}" class="admin-action-btn">
                                    مشاهده
                                </a>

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
                                        data-delete-message="آیا از حذف پیام «{{ $message->name }}» مطمئن هستید؟"
                                        data-delete-confirm="تأیید حذف پیام">
                                        حذف
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-users">
                            پیامی با این مشخصات پیدا نشد.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- صفحه‌بندی --}}
    <div class="admin-pagination">
        @include('partials.pagination', ['paginator' => $messages])
    </div>

</div>

@endsection

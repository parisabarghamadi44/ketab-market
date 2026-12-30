@extends('admin.layouts.app')

@section('title', 'مدیریت دسته‌بندی‌ها')

@section('page-title', 'مدیریت دسته‌بندی‌ها')

@section('content')

<div class="users-page admin-list-page">

    <div class="users-header">
        <div>
            <h3>مدیریت دسته‌بندی‌های کتاب</h3>
            <p>ایجاد، ویرایش و حذف دسته‌بندی‌های کتاب‌مارکت</p>
        </div>

        <div class="admin-header-actions">
            <div class="users-count">
                تعداد دسته‌بندی‌ها: {{ number_format($categories->total()) }}
            </div>

            <a href="{{ route('admin.categories.create') }}" class="admin-add-btn">
                + افزودن دسته‌بندی
            </a>
        </div>
    </div>

    {{-- جستجو --}}
    <form action="{{ route('admin.categories.index') }}" method="GET" class="users-filter">
        <input
            type="text"
            name="search"
            placeholder="جستجوی نام یا نامک دسته‌بندی..."
            value="{{ request('search') }}">

        <button type="submit">جستجو</button>

        <a href="{{ route('admin.categories.index') }}" class="clear-filter-btn">
            پاک کردن فیلتر
        </a>
    </form>

    {{-- جدول دسته‌بندی‌ها --}}
    <div class="users-table-wrapper">
        <table class="users-table admin-table">
            <thead>
                <tr>
                    <th>شناسه</th>
                    <th>نام دسته‌بندی</th>
                    <th>نامک (Slug)</th>
                    <th>توضیحات</th>
                    <th>تعداد کتاب</th>
                    <th>عملیات</th>
                </tr>
            </thead>

            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>

                        <td class="admin-cell-title">{{ $category->name }}</td>

                        <td>
                            <span class="admin-code-badge">{{ $category->slug }}</span>
                        </td>

                        <td class="admin-cell-description">
                            {{ \Illuminate\Support\Str::limit($category->description ?: 'بدون توضیح', 60) }}
                        </td>

                        <td>
                            <span class="admin-status-badge is-info">
                                {{ number_format($category->books_count) }} کتاب
                            </span>
                        </td>

                        <td>
                            <div class="admin-row-actions">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="admin-action-btn is-edit">
                                    ویرایش
                                </a>

                                <form
                                    action="{{ route('admin.categories.destroy', $category) }}"
                                    method="POST"
                                    class="admin-delete-form">
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="button"
                                        class="delete-user-btn"
                                        data-admin-delete
                                        data-delete-message="آیا از حذف دسته‌بندی «{{ $category->name }}» مطمئن هستید؟"
                                        data-delete-confirm="تأیید حذف دسته‌بندی">
                                        حذف
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-users">
                            دسته‌بندی‌ای پیدا نشد.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- صفحه‌بندی --}}
    <div class="admin-pagination">
        @include('partials.pagination', ['paginator' => $categories])
    </div>

</div>

@endsection

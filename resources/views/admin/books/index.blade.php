@extends('admin.layouts.app')

@section('title', 'مدیریت کتاب‌ها')

@section('page-title', 'مدیریت کتاب‌ها')

@section('content')

<div class="users-page admin-list-page">

    <div class="users-header">
        <div>
            <h3>مدیریت کتاب‌های سایت</h3>
            <p>مشاهده، ویرایش و حذف کتاب‌های ثبت‌شده در کتاب‌مارکت</p>
        </div>

        <div class="users-count">
            تعداد کتاب‌ها: {{ number_format($books->total()) }}
        </div>
    </div>

    {{-- جستجو و فیلتر --}}
    <form action="{{ route('admin.books.index') }}" method="GET" class="users-filter">
        <input
            type="text"
            name="search"
            placeholder="جستجوی عنوان، نویسنده یا شابک..."
            value="{{ request('search') }}">

        <select name="category">
            <option value="">همه دسته‌بندی‌ها</option>

            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <select name="availability">
            <option value="">همه وضعیت‌ها</option>
            <option value="available" @selected(request('availability') === 'available')>موجود</option>
            <option value="unavailable" @selected(request('availability') === 'unavailable')>ناموجود</option>
        </select>

        <button type="submit">جستجو</button>

        <a href="{{ route('admin.books.index') }}" class="clear-filter-btn">
            پاک کردن فیلتر
        </a>
    </form>

    {{-- جدول کتاب‌ها --}}
    <div class="users-table-wrapper">
        <table class="users-table admin-table">
            <thead>
                <tr>
                    <th>تصویر</th>
                    <th>عنوان کتاب</th>
                    <th>نویسنده</th>
                    <th>فروشنده</th>
                    <th>دسته‌بندی</th>
                    <th>قیمت</th>
                    <th>وضعیت</th>
                    <th>عملیات</th>
                </tr>
            </thead>

            <tbody>
                @forelse($books as $book)
                    @php
                        $bookImage = $book->images->firstWhere('is_primary', true)
                            ?? $book->images->first();
                    @endphp

                    <tr>
                        <td>
                            @if($bookImage && $bookImage->image)
                                <img
                                    src="{{ asset('storage/' . $bookImage->image) }}"
                                    alt="{{ $book->title }}"
                                    class="admin-table-image">
                            @else
                                <span class="admin-table-no-image">بدون تصویر</span>
                            @endif
                        </td>

                        <td class="admin-cell-title">{{ $book->title }}</td>

                        <td>{{ $book->author }}</td>

                        <td>{{ $book->user?->name ?? 'نامشخص' }}</td>

                        <td>{{ $book->category?->name ?? 'نامشخص' }}</td>

                        <td class="admin-cell-price">
                            {{ number_format($book->price) }}
                            <small>تومان</small>
                        </td>

                        <td>
                            @if($book->is_available)
                                <span class="admin-status-badge is-success">موجود</span>
                            @else
                                <span class="admin-status-badge is-danger">ناموجود</span>
                            @endif
                        </td>

                        <td>
                            <div class="admin-row-actions">
                                <a href="{{ route('admin.books.show', $book) }}" class="admin-action-btn">
                                    مشاهده
                                </a>

                                <a href="{{ route('admin.books.edit', $book) }}" class="admin-action-btn is-edit">
                                    ویرایش
                                </a>

                                <form
                                    action="{{ route('admin.books.destroy', $book) }}"
                                    method="POST"
                                    class="admin-delete-form">
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="button"
                                        class="delete-user-btn"
                                        data-admin-delete
                                        data-delete-message="آیا از حذف این کتاب مطمئن هستید؟"
                                        data-delete-confirm="تأیید حذف کتاب">
                                        حذف
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-users">
                            کتابی با این مشخصات پیدا نشد.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- صفحه‌بندی --}}
    <div class="admin-pagination">
        @include('partials.pagination', ['paginator' => $books])
    </div>

</div>

@endsection

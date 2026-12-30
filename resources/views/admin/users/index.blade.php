@extends('admin.layouts.app')

@section('title', 'مدیریت کاربران')

@section('page-title', 'مدیریت کاربران')

@section('content')

<div class="users-page">

    <div class="users-header">
        <div>
            <h3>مشاهده و مدیریت حساب‌های کاربری سایت</h3>
            <p>مشاهده، بررسی و مدیریت نقش و وضعیت کاربران کتاب‌مارکت</p>
        </div>

        <div class="users-count">
            تعداد کاربران: {{ $users->total() }}
        </div>
    </div>



    {{-- جستجو و فیلتر --}}
    <form action="{{ route('admin.users.index') }}"
          method="GET"
          class="users-filter">

        <input
            type="text"
            name="search"
            placeholder="جستجو نام یا ایمیل..."
            value="{{ request('search') }}">

        <select name="role">
            <option value="">همه نقش‌ها</option>

            <option value="admin"
                {{ request('role') == 'admin' ? 'selected' : '' }}>
                مدیر
            </option>

            <option value="user"
                {{ request('role') == 'user' ? 'selected' : '' }}>
                کاربر
            </option>
        </select>

        <button type="submit">جستجو</button>

        <a href="{{ route('admin.users.index') }}" class="clear-filter-btn">
    پاک کردن فیلتر
</a>

    </form>

    {{-- جدول کاربران --}}
    <div class="users-table-wrapper">

        <table class="users-table">

            <thead>
                <tr>
                    <th>شناسه</th>
                    <th>نام کاربر</th>
                    <th>ایمیل</th>
                    <th>شماره تماس</th>
                    <th>نقش</th>
                    <th>تاریخ ثبت‌نام</th>
                    <th>عملیات</th>
                </tr>
            </thead>

            <tbody>

                @forelse($users as $user)

                    <tr>

                        <td>{{ $user->id }}</td>

                        <td>{{ $user->name }}</td>

                        <td>{{ $user->email }}</td>

                        <td>{{ $user->phone ?? 'ثبت نشده' }}</td>

                        <td>
                            @if($user->role === 'admin')
                                <span class="role-badge admin-badge">
                                    مدیر
                                </span>
                            @else
                                <span class="role-badge user-badge">
                                    کاربر
                                </span>
                            @endif
                        </td>

                        <td>
                            {{ $user->created_at?->format('Y/m/d') }}
                        </td>

                        <td>

                            <div class="user-actions">

                                @if(auth()->id() !== $user->id)

                                    {{-- تغییر نقش --}}
                                    <form
                                        action="{{ route('admin.users.updateRole', $user) }}"
                                        method="POST">

                                        @csrf
                                        @method('PATCH')

                                        <select name="role"
                                                class="role-select"
                                                onchange="this.form.submit()">

                                            <option value="user"
                                                {{ $user->role === 'user' ? 'selected' : '' }}>
                                                کاربر
                                            </option>

                                            <option value="admin"
                                                {{ $user->role === 'admin' ? 'selected' : '' }}>
                                                مدیر
                                            </option>

                                        </select>

                                    </form>

                                    {{-- حذف کاربر --}}
                                    <form action="{{ route('admin.users.destroy', $user->id) }}"
      method="POST"
      class="delete-user-form">

    @csrf
    @method('DELETE')

    <button type="button" class="delete-user-btn"
            data-admin-delete
            data-delete-message="آیا از حذف این کاربر مطمئن هستید؟"
            data-delete-confirm="تأیید حذف کاربر">
        حذف
    </button>

</form>

                                @else

                                    <span class="current-user">
                                        حساب شما
                                    </span>

                                @endif

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="empty-users">
                            کاربری پیدا نشد.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- صفحه‌بندی --}}
    <div class="admin-pagination">
        @include('partials.pagination', ['paginator' => $users])
    </div>

</div>





@endsection

@extends('layouts.app')

@section('title', 'پنل کاربری فروشنده')

@section('breadcrumb')
    @include('partials.breadcrumb', ['items' => [
        ['label' => 'پنل کاربری فروشنده'],
    ]])
@endsection

@section('content')


<div class="seller-dashboard">

    <h2>پنل کاربری فروشنده</h2>

    {{-- آمار فروشنده --}}
    <div class="seller-stat-card">

        <h3>
            تعداد کل کتاب‌های من
            <span>{{ $totalBooks }}</span>
        </h3>

        <a href="{{ route('seller.orders.index') }}"
           class="seller-orders-btn">
           سبد فروش
        </a>

    </div>

<div class="seller-filter-box">

    <form action="{{ url()->current() }}" method="GET"
          class="seller-filter-form">

        {{-- جستجوی نام کتاب --}}
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="جستجو نام کتاب..."
            class="seller-search-input"
        >

        {{-- وضعیت کتاب --}}
        <select name="status" class="seller-status-select">

    <option value="">همه وضعیت‌ها</option>

    <option value="sold"
        {{ request('status') == 'sold' ? 'selected' : '' }}>
        فروخته شده
    </option>

    <option value="unsold"
        {{ request('status') == 'unsold' ? 'selected' : '' }}>
        فروخته نشده
    </option>

    <option value="reserved"
        {{ request('status') == 'reserved' ? 'selected' : '' }}>
        رزرو شده
    </option>

</select>

        {{-- دکمه جستجو --}}
        <button type="submit" class="seller-filter-btn">
            <i class="fas fa-search"></i>
            جستجو
        </button>

        {{-- پاک کردن فیلتر --}}
        <a href="{{ url()->current() }}" class="seller-clear-btn">
            پاک کردن فیلتر
        </a>

    </form>

</div>
    {{-- کتاب‌های ثبت‌شده --}}
    <div class="seller-books-section">

        <h2>کتاب‌های ثبت‌شده من</h2>

        @if($books->count() > 0)

            <div class="seller-books-table-wrapper">

                <table class="seller-books-table">

                    <thead>
                        <tr>
                            <th>تصویر</th>
                            <th>عنوان کتاب</th>
                            <th>نویسنده</th>
                            <th>قیمت</th>
                            <th>وضعیت کتاب</th>
                            <th>جزئیات</th>
                            <th>ویرایش</th>
                            <th>حذف</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($books as $book)
                        
                            @php
    $isPaid = $book->paid_order_items_count > 0;
    $isReserved = !$isPaid && $book->reserved_order_items_count > 0;
    $isLocked = $isPaid || $isReserved;
@endphp

                            <tr>

                                {{-- تصویر --}}
                                <td>

                                    @php
                                        $bookImage = $book->images
                                            ->firstWhere('is_primary', true)
                                            ?? $book->images->first();
                                    @endphp

                                    @if($bookImage && $bookImage->image)

                                        <img
                                            src="{{ asset('storage/' . $bookImage->image) }}"
                                            alt="{{ $book->title }}"
                                            class="seller-book-image">

                                    @else

                                        <div class="no-book-image">
                                            بدون تصویر
                                        </div>

                                    @endif

                                </td>


                                {{-- عنوان --}}
                                <td>
                                    {{ $book->title }}
                                </td>


                                {{-- نویسنده --}}
                                <td>
                                    {{ $book->author }}
                                </td>


                                {{-- قیمت --}}
                                <td>
                                    {{ number_format($book->price) }}
                                    تومان
                                </td>


                                {{-- وضعیت کتاب --}}
<td>

    @if($isPaid)

        <span class="book-sale-status sold">
            <i class="fas fa-circle-check"></i>
            فروخته شده
        </span>

    @elseif($isReserved)

        <span class="book-sale-status reserved">
            <i class="fas fa-hourglass-half"></i>
            رزرو شده
        </span>

    @else

        <span class="book-sale-status available">
            <i class="fas fa-book"></i>
            فروخته نشده
        </span>

    @endif

</td>

                                {{-- جزئیات --}}
                                <td>
@if($book->id)
    <a href="{{ route('books.show', ['book' => $book->id]) }}"
       class="seller-detail-button">
        مشاهده 
    </a>
@endif

                                </td>

{{-- ویرایش --}}
<td>

    @if($isLocked)

        <button
            type="button"
            class="seller-disabled-button"
            disabled>
            ویرایش
        </button>

    @else

       <a
    href="{{ route('seller.books.edit', $book->id) }}"
    class="seller-edit-button">
    ویرایش
</a>

    @endif

</td>

                                {{-- حذف --}}
<td>

    @if($isLocked)

        <button
        type="button"
        class="seller-disabled-button"
        disabled
        title="{{ $isPaid ? 'کتاب فروخته شده است' : 'کتاب رزرو شده است' }}">
            حذف
        </button>

    @else

        <form
    action="{{ route('seller.books.destroy', ['id' => $book->id]) }}"
    method="POST"
    class="delete-book-form">

            @csrf
            @method('DELETE')

            <button
                type="button"
                class="seller-delete-button"
                onclick="openDeletePopup(this)">

                حذف

            </button>

        </form>

    @endif

</td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="seller-empty">

                <h3>هنوز کتابی ثبت نکرده‌اید.</h3>

            </div>

        @endif

    </div>


    {{-- ثبت کتاب جدید --}}
    <div class="seller-add-button">

        <a href="{{ route('books.create') }}">
            + ثبت کتاب جدید
        </a>

    </div>

</div>



{{-- پاپ‌آپ تأیید حذف کتاب --}}
<div id="deleteBookPopup" class="custom-popup">

    <div class="popup-content">


        <h3> ! آیا از حذف این کتاب مطمئن هستید؟</h3>

        <div class="popup-buttons">

            <button
                type="button"
                class="popup-confirm"
                onclick="confirmDeleteBook()">

                تأیید حذف

            </button>

            <button
                type="button"
                class="popup-cancel"
                onclick="closeDeletePopup()">

                انصراف

            </button>

        </div>

    </div>

</div>



<script>
    let selectedDeleteForm = null;

    function openDeletePopup(button) {

        selectedDeleteForm = button.closest('.delete-book-form');

        document
            .getElementById('deleteBookPopup')
            .classList.add('show');

    }

    function closeDeletePopup() {

        document
            .getElementById('deleteBookPopup')
            .classList.remove('show');

        selectedDeleteForm = null;

    }

    function confirmDeleteBook() {

        if (selectedDeleteForm) {
            selectedDeleteForm.submit();
        }

    }

    document.getElementById('deleteBookPopup').addEventListener('click', function(event) {

        if (event.target === this) {
            closeDeletePopup();
        }

    });
</script>

@endsection


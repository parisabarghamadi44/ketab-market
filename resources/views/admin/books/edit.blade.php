@extends('admin.layouts.app')

@section('title', 'ویرایش کتاب')

@section('page-title', 'ویرایش کتاب')

@section('content')

<div class="users-page admin-form-page">

    <div class="users-header">
        <div>
            <h3>ویرایش کتاب</h3>
            <p>اطلاعات کتاب «{{ $book->title }}» را ویرایش کنید.</p>
        </div>

        <a href="{{ route('admin.books.index') }}" class="clear-filter-btn">
            بازگشت به لیست
        </a>
    </div>

    <div class="admin-form-card">
        <form action="{{ route('admin.books.update', $book) }}" method="POST" novalidate>
            @csrf
            @method('PUT')

            <div class="admin-form-grid">
                <div class="admin-form-group">
                    <label for="title">عنوان کتاب *</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title', $book->title) }}"
                        class="{{ $errors->has('title') ? 'is-invalid' : '' }}">

                    @error('title')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="author">نویسنده *</label>
                    <input
                        type="text"
                        id="author"
                        name="author"
                        value="{{ old('author', $book->author) }}"
                        class="{{ $errors->has('author') ? 'is-invalid' : '' }}">

                    @error('author')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="publisher">ناشر</label>
                    <input
                        type="text"
                        id="publisher"
                        name="publisher"
                        value="{{ old('publisher', $book->publisher) }}"
                        class="{{ $errors->has('publisher') ? 'is-invalid' : '' }}">

                    @error('publisher')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="isbn">شابک</label>
                    <input
                        type="text"
                        id="isbn"
                        name="isbn"
                        value="{{ old('isbn', $book->isbn) }}"
                        class="{{ $errors->has('isbn') ? 'is-invalid' : '' }}">

                    @error('isbn')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="category_id">دسته‌بندی *</label>
                    <select
                        id="category_id"
                        name="category_id"
                        class="{{ $errors->has('category_id') ? 'is-invalid' : '' }}">
                        @foreach($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                @selected(old('category_id', $book->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('category_id')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="price">قیمت (تومان) *</label>
                    <input
                        type="number"
                        id="price"
                        name="price"
                        min="0"
                        value="{{ old('price', $book->price) }}"
                        class="{{ $errors->has('price') ? 'is-invalid' : '' }}">

                    @error('price')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="condition">وضعیت ظاهری *</label>
                    <select
                        id="condition"
                        name="condition"
                        class="{{ $errors->has('condition') ? 'is-invalid' : '' }}">
                        <option value="new" @selected(old('condition', $book->condition) === 'new')>نو</option>
                        <option value="very_good" @selected(old('condition', $book->condition) === 'very_good')>بسیار خوب</option>
                        <option value="good" @selected(old('condition', $book->condition) === 'good')>خوب</option>
                        <option value="acceptable" @selected(old('condition', $book->condition) === 'acceptable')>قابل قبول</option>
                    </select>

                    @error('condition')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="province">استان</label>
                    <select
                        id="province"
                        name="province"
                        class="{{ $errors->has('province') ? 'is-invalid' : '' }}">
                        <option value="">انتخاب استان</option>
                        @foreach(config('provinces', []) as $province)
                            <option value="{{ $province }}" @selected(old('province', $book->province) === $province)>
                                {{ $province }}
                            </option>
                        @endforeach
                    </select>

                    @error('province')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group admin-form-checkbox">
                    <input type="hidden" name="is_available" value="0">

                    <label for="is_available">
                        <input
                            type="checkbox"
                            id="is_available"
                            name="is_available"
                            value="1"
                            @checked(old('is_available', $book->is_available))>

                        این کتاب برای فروش موجود است
                    </label>
                </div>
            </div>

            <div class="admin-form-group">
                <label for="description">توضیحات</label>
                <textarea
                    id="description"
                    name="description"
                    rows="6"
                    class="{{ $errors->has('description') ? 'is-invalid' : '' }}">{{ old('description', $book->description) }}</textarea>

                @error('description')
                    <span class="admin-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="admin-form-actions">
                <button type="submit" class="admin-submit-btn">
                    ذخیره تغییرات
                </button>

                <a href="{{ route('admin.books.show', $book) }}" class="clear-filter-btn">
                    انصراف
                </a>
            </div>
        </form>
    </div>

</div>

@endsection

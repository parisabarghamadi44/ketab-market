@php
    $category = $category ?? null;
    $isEdit = $category !== null;
@endphp

<div class="admin-form-card category-form-card">
    <form action="{{ $action }}" method="POST" novalidate>
        @csrf

        @if($method !== 'POST')
            @method($method)
        @endif

        <div class="admin-form-group">
            <label for="name">نام دسته‌بندی *</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $category?->name) }}"
                class="{{ $errors->has('name') ? 'is-invalid' : '' }}"
                placeholder="مثلاً: رمان، برنامه نویسی و ...">

            @error('name')
                <span class="admin-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="admin-form-group">
            <label for="slug">نامک (Slug)</label>
            <input
                type="text"
                id="slug"
                name="slug"
                value="{{ old('slug', $category?->slug) }}"
                class="{{ $errors->has('slug') ? 'is-invalid' : '' }}"
                placeholder="در صورت خالی بودن به صورت خودکار ساخته می‌شود">

            <small class="admin-field-hint">
                نامک در آدرس دسته‌بندی استفاده می‌شود و باید یکتا باشد.
            </small>

            @error('slug')
                <span class="admin-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="admin-form-group">
            <label for="description">توضیحات</label>
            <textarea
                id="description"
                name="description"
                rows="5"
                class="{{ $errors->has('description') ? 'is-invalid' : '' }}"
                placeholder="توضیحات کوتاهی درباره این دسته‌بندی بنویسید...">{{ old('description', $category?->description) }}</textarea>

            @error('description')
                <span class="admin-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="admin-form-actions">
            <button type="submit" class="admin-submit-btn">
                {{ $isEdit ? 'ذخیره تغییرات' : 'ایجاد دسته‌بندی' }}
            </button>

            <a href="{{ route('admin.categories.index') }}" class="clear-filter-btn">
                انصراف
            </a>
        </div>
    </form>
</div>

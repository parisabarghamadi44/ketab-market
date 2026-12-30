@extends('layouts.app')

@section('title', 'ویرایش کتاب')

@section('content')

<div class="container section">
    <div class="form-card edit-book-card">

        <h2>ویرایش کتاب</h2>

        <p class="form-description">اطلاعات کتاب خود را ویرایش کنید.</p>

        @if(session('image_delete_error'))
            <div class="toast toast-error">
                ! {{ session('image_delete_error') }}
            </div>
        @endif

        <form
            action="{{ route('seller.books.update', $book->id) }}"
            method="POST"
            enctype="multipart/form-data"
            class="edit-book-form"
            novalidate>

        @csrf
        @method('PUT')

        {{-- عنوان کتاب --}}
        <div class="form-group">
            <label>عنوان کتاب *</label>

            <input
                type="text"
                name="title"
                value="{{ old('title', $book->title) }}"
                class="{{ $errors->sellerBook->has('title') ? 'is-invalid' : '' }}">

            @if($errors->sellerBook->has('title'))
                <small class="field-error">
                    {{ $errors->sellerBook->first('title') }}
                </small>
            @endif
        </div>

        {{-- نویسنده --}}
        <div class="form-group">
            <label>نویسنده *</label>

            <input
                type="text"
                name="author"
                value="{{ old('author', $book->author) }}"
                class="{{ $errors->sellerBook->has('author') ? 'is-invalid' : '' }}">

            @if($errors->sellerBook->has('author'))
                <small class="field-error">
                    {{ $errors->sellerBook->first('author') }}
                </small>
            @endif
        </div>

        {{-- ناشر --}}
        <div class="form-group">
            <label>ناشر</label>

            <input
                type="text"
                name="publisher"
                value="{{ old('publisher', $book->publisher) }}"
                class="{{ $errors->sellerBook->has('publisher') ? 'is-invalid' : '' }}">

            @if($errors->sellerBook->has('publisher'))
                <small class="field-error">
                    {{ $errors->sellerBook->first('publisher') }}
                </small>
            @endif
        </div>

        {{-- شابک --}}
        <div class="form-group">
            <label>شابک</label>

            <input
                type="text"
                name="isbn"
                value="{{ old('isbn', $book->isbn) }}"
                class="{{ $errors->sellerBook->has('isbn') ? 'is-invalid' : '' }}">

            @if($errors->sellerBook->has('isbn'))
                <small class="field-error">
                    {{ $errors->sellerBook->first('isbn') }}
                </small>
            @endif
        </div>

        {{-- قیمت --}}
        <div class="form-group">
            <label>قیمت (تومان) *</label>

            <input
                type="number"
                name="price"
                value="{{ old('price', $book->price) }}"
                min="0"
                class="{{ $errors->sellerBook->has('price') ? 'is-invalid' : '' }}">

            @if($errors->sellerBook->has('price'))
                <small class="field-error">
                    {{ $errors->sellerBook->first('price') }}
                </small>
            @endif
        </div>

        {{-- دسته‌بندی --}}
        <div class="form-group">
            <label>دسته‌بندی *</label>

            <select
                name="category_id"
                class="{{ $errors->sellerBook->has('category_id') ? 'is-invalid' : '' }}">

                @foreach($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>

                        {{ $category->name }}

                    </option>
                @endforeach

            </select>

            @if($errors->sellerBook->has('category_id'))
                <small class="field-error">
                    {{ $errors->sellerBook->first('category_id') }}
                </small>
            @endif
        </div>

        {{-- وضعیت ظاهری --}}
        <div class="form-group">
            <label>وضعیت ظاهری کتاب *</label>
<select
                name="condition"
                class="{{ $errors->sellerBook->has('condition') ? 'is-invalid' : '' }}">

                <option value="new" {{ old('condition', $book->condition) == 'new' ? 'selected' : '' }}>
                    نو
                </option>

                <option value="very_good" {{ old('condition', $book->condition) == 'very_good' ? 'selected' : '' }}>
                    بسیار خوب
                </option>

                <option value="good" {{ old('condition', $book->condition) == 'good' ? 'selected' : '' }}>
                    خوب
                </option>

                <option value="acceptable" {{ old('condition', $book->condition) == 'acceptable' ? 'selected' : '' }}>
                    قابل قبول
                </option>

            </select>

            @if($errors->sellerBook->has('condition'))
                <small class="field-error">
                    {{ $errors->sellerBook->first('condition') }}
                </small>
            @endif
        </div>

        {{-- استان --}}
        <div class="form-group">
            <label>استان *</label>

            <select name="province" class="{{ $errors->sellerBook->has('province') ? 'is-invalid' : '' }}">
                <option value="" disabled @selected(!old('province', $book->province))>انتخاب استان</option>
                @foreach(config('provinces', []) as $province)
                    <option value="{{ $province }}" @selected(old('province', $book->province) == $province)>
                        {{ $province }}
                    </option>
                @endforeach
            </select>

            @if($errors->sellerBook->has('province'))
                <small class="field-error">
                    {{ $errors->sellerBook->first('province') }}
                </small>
            @endif
        </div>

        {{-- توضیحات --}}
        <div class="form-group">
            <label>توضیحات</label>

            <textarea
                name="description"
                class="{{ $errors->sellerBook->has('description') ? 'is-invalid' : '' }}">{{ old('description', $book->description) }}</textarea>

            @if($errors->sellerBook->has('description'))
                <small class="field-error">
                    {{ $errors->sellerBook->first('description') }}
                </small>
            @endif
        </div>

        {{-- تصاویر فعلی --}}

<div class="form-group">

    <label>تصاویر فعلی کتاب</label>

    <div class="book-images-grid">

        @foreach($book->images as $image)

            <div class="book-image-item">

                <img
                    src="{{ asset('storage/' . $image->image) }}"
                    alt="تصویر کتاب">

                @if($image->is_primary)
                    <span>تصویر اصلی</span>
                @endif

                <label>
                    <input
                        type="checkbox"
                        name="delete_images[]"
                        value="{{ $image->id }}">
                    حذف این تصویر
                </label>

            </div>

        @endforeach

    </div>

</div>

{{-- تصاویر جدید --}}

<div class="form-group">

    <label for="images">
        افزودن تصاویر جدید (حداکثر ۱۰ تصویر در مجموع)
    </label>

    <input
        type="file"
        id="images"
        name="images[]"
        multiple
        accept="image/jpeg,image/png,image/webp">

    <small>هر تصویر حداکثر ۲ مگابایت</small>

    @if($errors->sellerBook->has('images'))
        <small class="field-error">
            {{ $errors->sellerBook->first('images') }}
        </small>
    @endif

    @if($errors->sellerBook->has('images.*'))
        <small class="field-error">
            {{ $errors->sellerBook->first('images.*') }}
        </small>
    @endif

    {{-- کادر برش تصاویر --}}

    <div id="crop-editor" style="display:none;">

        <label>تنظیم کادر تصویر</label>

        <div class="crop-image-container">
            <img id="crop-image" src="" alt="تصویر کتاب">
        </div>

        <p id="crop-counter"></p>

        <div class="crop-buttons1">

            <button type="button" id="zoom-in">
                بزرگ‌نمایی +
            </button>

            <button type="button" id="zoom-out">
                کوچک‌نمایی -
            </button>

            <button type="button" id="crop-next">
                تأیید برش و تصویر بعدی
            </button>

        </div>

    </div>

    {{-- پیش‌نمایش تصاویر برش خورده --}}

    <div id="cropped-preview"></div>

</div>

        {{-- دکمه‌ها --}}
        <div class="btn-back">

            <button type="submit" class="btn">
                ذخیره تغییرات
            </button>

            <a href="{{ route('seller.dashboard') }}" class="btn">
                بازگشت
            </a>

        </div>

    </form>

    </div>
</div>


<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const input = document.getElementById('images');
    const editor = document.getElementById('crop-editor');
    const image = document.getElementById('crop-image');
    const counter = document.getElementById('crop-counter');
    const preview = document.getElementById('cropped-preview');
    const form = document.querySelector('.edit-book-form');

    let cropper = null;
    let selectedFiles = [];
    let croppedFiles = [];
    let currentIndex = 0;
function showToast(message, type = 'success') {

    const oldToast = document.querySelector('.toast');

    if (oldToast) {
        oldToast.remove();
    }

    const toast = document.createElement('div');

   toast.classList.add('toast');

if (type === 'success') {
    toast.classList.add('toast-success');
} else {
    toast.classList.add('toast-error');
}

    const icon = type === 'success' ? '✓' : '!';

    toast.textContent = icon + ' ' + message;

    document.body.appendChild(toast);

    setTimeout(function () {
        toast.remove();
    }, 4000);
}
  
    // انتخاب تصاویر جدید
    input.addEventListener('change', function () {

        selectedFiles = Array.from(input.files);

        croppedFiles = [];
        currentIndex = 0;
        preview.innerHTML = '';

        if (selectedFiles.length > 10) {
            showToast('حداکثر ۱۰ تصویر می‌توانید انتخاب کنید.','error');
            input.value = '';
            selectedFiles = [];
            return;
        }

        if (selectedFiles.some(file => file.size > 2 * 1024 * 1024)) {
            showToast('حجم هر تصویر نباید بیشتر از ۲ مگابایت باشد.','error');
            input.value = '';
            selectedFiles = [];
            return;
        }

        if (selectedFiles.length === 0) {
            return;
        }

        openCropEditor();
    });

    // باز کردن ویرایشگر برش
    function openCropEditor() {

        const file = selectedFiles[currentIndex];

        const reader = new FileReader();

        reader.onload = function (event) {

            image.src = event.target.result;
            editor.style.display = 'block';

            counter.textContent =
                'تصویر ' + (currentIndex + 1) +
                ' از ' + selectedFiles.length;

            image.onload = function () {

                if (cropper) {
                    cropper.destroy();
                }

                cropper = new Cropper(image, {
                    aspectRatio: 3 / 4,
                    viewMode: 1,
                    dragMode: 'move',
                    autoCropArea: 1,
                    responsive: true,
                    background: false,
                    movable: true,
                    zoomable: true,
                    cropBoxMovable: true,
                    cropBoxResizable: true
                });

            };
        };

        reader.readAsDataURL(file);
    }

    // بزرگ نمایی
    document.getElementById('zoom-in').onclick = function () {
        if (cropper) cropper.zoom(0.1);
    };

    // کوچک نمایی
    document.getElementById('zoom-out').onclick = function () {
        if (cropper) cropper.zoom(-0.1);
    };

    // تأیید برش هر تصویر
    document.getElementById('crop-next').addEventListener('click', function () {

        if (!cropper) return;

        const canvas = cropper.getCroppedCanvas({
            width: 600,
            height: 800,
            fillColor: '#ffffff'
        });

        if (!canvas) {
            showToast('خطا در برش تصویر.','error');
            return;
        }

        canvas.toBlob(function (blob) {

            if (!blob) {
                showToast('خطا در آماده‌سازی تصویر.','error');
                return;
            }

            const file = new File(
                [blob],
                'book-image-' + (currentIndex + 1) + '.jpg',
                { type: 'image/jpeg' }
            );

            croppedFiles.push(file);

            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.className = 'cropped-thumbnail';

            preview.appendChild(img);

            currentIndex++;

            cropper.destroy();
            cropper = null;

            if (currentIndex < selectedFiles.length) {

                openCropEditor();

            } else {
finishCropping();

            }

        }, 'image/jpeg', 0.90);

    });

    // اتمام برش تمام تصاویر
    function finishCropping() {

        const dataTransfer = new DataTransfer();

        croppedFiles.forEach(function (file) {
            dataTransfer.items.add(file);
        });

        input.files = dataTransfer.files;

        editor.style.display = 'none';

        showToast('تمام تصاویر با موفقیت آماده شدند.','success');

    }

    // جلوگیری از ذخیره بدون تأیید برش
    form.addEventListener('submit', function (e) {

        if (
            selectedFiles.length > 0 &&
            croppedFiles.length !== selectedFiles.length
        ) {

            e.preventDefault();

            showToast('لطفاً برش تمام تصاویر را تأیید  کنید.','error');

            return;
        }

    });

    // جلوگیری از حذف تمام تصاویر فعلی
    const deleteCheckboxes = document.querySelectorAll(
        'input[name="delete_images[]"]'
    );

    const currentImageCount = deleteCheckboxes.length;

    deleteCheckboxes.forEach(function (checkbox) {

        checkbox.addEventListener('change', function () {

            const checkedCount = document.querySelectorAll(
                'input[name="delete_images[]"]:checked'
            ).length;

            if (checkedCount >= currentImageCount) {

                checkbox.checked = false;

                showToast('اجازه حذف تمام تصاویر کتاب را ندارید.','error');

            }

        });

    });

});
</script>

@endsection
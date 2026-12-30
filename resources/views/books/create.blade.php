@extends('layouts.app')

@section('title', 'ثبت کتاب جدید')

@section('content')

<div class="container section">
    <div class="form-card">

        <h2>ثبت کتاب جدید</h2>

        <p class="form-description"> اطلاعات کتاب خود را وارد کنید.</p>

        <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data" novalidate>

            @csrf

            <div class="form-group">
            <label>عنوان کتاب *</label>

            <input
            type="text"
            name="title"
            value="{{ old('title') }}"
            class="{{ $errors->book->has('title') ? 'is-invalid' : '' }}">

            @if($errors->book->has('title'))
                <small class="field-error">
                    {{ $errors->book->first('title') }}
                </small>
            @endif
            </div>
            <div class="form-group">
            <label>نام نویسنده *</label>

            <input
            type="text"
            name="author"
            value="{{ old('author') }}"
            class="{{ $errors->book->has('author') ? 'is-invalid' : '' }}">

            @if($errors->book->has('author'))
                <small class="field-error">
                    {{ $errors->book->first('author') }}
                </small>
            @endif
            </div>
            

            <div class="form-group">
                <label>نام ناشر</label>
                <input type="text" name="publisher"
                value="{{ old('publisher') }}">
            </div>

            <div class="form-group">
                <label>شابک کتاب </label>
                <input type="text" name="isbn"
                value="{{ old('isbn') }}">
            </div>

            <div class="form-group">
                <label>توضیحات</label>
                <textarea name="description" class="{{ $errors->book->has('description') ? 'is-invalid' : '' }}">{{ old('description') }}</textarea>
                @if($errors->book->has('description'))
                    <small class="field-error">
                        {{ $errors->book->first('description') }}
                    </small>
                @endif
            </div>

            <div class="form-group">
            <label>دسته‌بندی کتاب *</label>

            <select name="category_id"
            class="{{ $errors->book->has('category_id') ? 'is-invalid' : '' }}">


            <option value=""  selected disabled>انتخاب دسته‌بندی</option>

            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                @selected(old('category_id') == $category->id)>
                {{ $category->name }}
                </option>
            @endforeach

            </select>

            @if($errors->book->has('category_id'))
                <small class="field-error">
                    {{ $errors->book->first('category_id') }}
                </small>
            @endif
            </div>

            <div class="form-group">
            <label>قیمت کتاب (تومان) *</label>

            <input
            type="number"
            name="price"
            min="0"
            value="{{ old('price') }}"
            class="{{ $errors->book->has('price') ? 'is-invalid' : '' }}">
            @if($errors->book->has('price'))
                <small class="field-error">
                    {{ $errors->book->first('price') }}
                </small>
            @endif
            </div>

           <div class="form-group">
            <label>وضعیت ظاهری کتاب *</label>

            <select
                name="condition"
                class="{{ $errors->book->has('condition') ? 'is-invalid' : '' }}">


                <option value="" selected disabled>انتخاب وضعیت ظاهری</option>

                <option value="new" @selected(old('condition') == 'new')>نو</option>
                <option value="very_good" @selected(old('condition') == 'very_good')>بسیار خوب</option>
                <option value="good" @selected(old('condition') == 'good')>خوب</option>
                <option value="acceptable" @selected(old('condition') == 'acceptable')>قابل قبول</option>
            </select>

            @if($errors->book->has('condition'))
                <small class="field-error">
                    {{ $errors->book->first('condition') }}
                </small>
            @endif
            </div>

            <div class="form-group">
                <label>استان *</label>

                <select name="province" class="{{ $errors->book->has('province') ? 'is-invalid' : '' }}">
                    <option value="" selected disabled>انتخاب استان</option>
                    @foreach(config('provinces', []) as $province)
                        <option value="{{ $province }}" @selected(old('province') == $province)>
                            {{ $province }}
                        </option>
                    @endforeach
                </select>

                @if($errors->book->has('province'))
                    <small class="field-error">
                        {{ $errors->book->first('province') }}
                    </small>
                @endif
            </div>


<div class="form-group">

    <label for="images">تصاویر جلد کتاب *</label>

    <input
    type="file"
    id="images"
    name="images[]"
    accept="image/jpeg,image/png,image/webp"
    multiple
    class="{{ $errors->book->has('images') ? 'is-invalid' : '' }}"
    required>
    
@if($errors->book->has('images'))
                <small class="field-error">
                    {{ $errors->book->first('images') }}
                </small>
            @endif
    <input type="hidden" id="crop-confirmed" value="0">

    <small>حداکثر ۱۰ تصویر، هر تصویر حداکثر ۲ مگابایت</small>

    <div id="crop-editor" style="display:none;" >
        <label for="images"> تنظیم کادر تصویر</label>
    

        <div class="crop-image-container">
            <img id="crop-image" src="" alt="تصویر برای برش">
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

    <div id="cropped-preview"></div>

</div>


            <button type="submit" class="btn form-submit"> ثبت کتاب</button>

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
    const nextButton = document.getElementById('crop-next');
    const preview = document.getElementById('cropped-preview');
    const form = document.querySelector('.form-card form');

    let cropper = null;
    let selectedFiles = [];
    let croppedFiles = [];
    let currentIndex = 0;
    let isCroppingComplete = false;

    // نمایش پاپ آپ
        // نمایش پاپ‌آپ با استایل اصلی سایت
function showPopup(message, type = 'error') {

    document.querySelectorAll('.toast').forEach(p => p.remove());

    const popup = document.createElement('div');

    popup.classList.add('toast');

    if (type === 'success') {
        popup.classList.add('toast-success');
        popup.textContent = '✓ ' + message;
    } else {
        popup.classList.add('toast-error');
        popup.textContent = '! ' + message;
    }

    document.body.appendChild(popup);

    setTimeout(function () {
        popup.remove();
    }, 4500);
}
    // انتخاب تصاویر
    input.addEventListener('change', function () {

        selectedFiles = Array.from(input.files);

        croppedFiles = [];
        currentIndex = 0;
        isCroppingComplete = false;

        preview.innerHTML = '';

        document.querySelectorAll('.image-ready-message')
            .forEach(message => message.remove());

        if (selectedFiles.length > 10) {
            showPopup('حداکثر ۱۰ تصویر می‌توانید انتخاب کنید.');
            input.value = '';
            selectedFiles = [];
            return;
        }

        if (selectedFiles.some(file => file.size > 2 * 1024 * 1024)) {

            showPopup('حجم هر تصویر نباید بیشتر از ۲ مگابایت باشد.');

            input.value = '';
            selectedFiles = [];
            return;
        }

        if (selectedFiles.length === 0) return;

        openCropEditor();
    });

    // باز کردن ویرایشگر تصویر
    function openCropEditor() {

        const file = selectedFiles[currentIndex];

        const reader = new FileReader();

        reader.onload = function (event) {

            image.onload = function () {

                if (cropper) cropper.destroy();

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

            image.src = event.target.result;

            editor.style.display = 'block';

            counter.textContent =
                'تصویر ' + (currentIndex + 1) +
                ' از ' + selectedFiles.length;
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

    // تأیید برش تصویر
    nextButton.addEventListener('click', function () {

        if (!cropper) return;

        const canvas = cropper.getCroppedCanvas({

            width: 600,
            height: 800,
            fillColor: '#ffffff'

        });

        if (!canvas) {
            showPopup('خطا در برش تصویر. دوباره تلاش کنید.');
            return;
        }

        canvas.toBlob(function (blob) {

            if (!blob) {
                showPopup('خطا در آماده‌سازی تصویر.');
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

    // پایان برش تمام تصاویر
    function finishCropping() {

        const dataTransfer = new DataTransfer();

        croppedFiles.forEach(function (file) {
            dataTransfer.items.add(file);
        });

        input.files = dataTransfer.files;

        isCroppingComplete = true;

        editor.style.display = 'none';

        showPopup(
    'تمام تصاویر با موفقیت آماده شدند.',
    'success'
);
    }

    // جلوگیری از ثبت کتاب بدون تأیید برش
    form.addEventListener('submit', function (e) {

        if (selectedFiles.length > 0 && !isCroppingComplete) {

            e.preventDefault();

            showPopup(
    'لطفاً برش تمام تصاویر را تأیید کنید.',
    'error'
);
            editor.style.display = 'block';

            return false;
        }

    });

});
</script>

@endsection
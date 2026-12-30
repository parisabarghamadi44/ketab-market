@extends('admin.layouts.app')

@section('title', 'افزودن دسته‌بندی')

@section('page-title', 'افزودن دسته‌بندی')

@section('content')

<div class="users-page admin-form-page">

    <div class="users-header">
        <div>
            <h3>افزودن دسته‌بندی جدید</h3>
            <p>دسته‌بندی جدیدی برای کتاب‌ها ایجاد کنید.</p>
        </div>

        <a href="{{ route('admin.categories.index') }}" class="clear-filter-btn">
            بازگشت به لیست
        </a>
    </div>

    @include('admin.categories.form', [
        'action' => route('admin.categories.store'),
        'method' => 'POST',
        'category' => null,
    ])

</div>

@endsection

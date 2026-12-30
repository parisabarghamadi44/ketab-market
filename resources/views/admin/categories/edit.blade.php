@extends('admin.layouts.app')

@section('title', 'ویرایش دسته‌بندی')

@section('page-title', 'ویرایش دسته‌بندی')

@section('content')

<div class="users-page admin-form-page">

    <div class="users-header">
        <div>
            <h3>ویرایش دسته‌بندی «{{ $category->name }}»</h3>
            <p>اطلاعات این دسته‌بندی را ویرایش کنید.</p>
        </div>

        <a href="{{ route('admin.categories.index') }}" class="clear-filter-btn">
            بازگشت به لیست
        </a>
    </div>

    @include('admin.categories.form', [
        'action' => route('admin.categories.update', $category),
        'method' => 'PUT',
        'category' => $category,
    ])

</div>

@endsection

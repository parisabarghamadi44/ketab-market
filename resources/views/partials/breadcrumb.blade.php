@php
    $crumbs = $items ?? [];
@endphp

<nav class="breadcrumb-nav" aria-label="نوار مسیر">
    <div class="container breadcrumb-inner">
        <a href="{{ route('home') }}">
            <i class="fa-solid fa-house"></i>
            صفحه اصلی
        </a>

        @foreach($crumbs as $crumb)
            <span class="breadcrumb-sep" aria-hidden="true">/</span>
            @if(!empty($crumb['url']))
                <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
            @else
                <span class="breadcrumb-current" aria-current="page">{{ $crumb['label'] }}</span>
            @endif
        @endforeach
    </div>
</nav>

@php
    $conditionLabels = [
        'new' => 'نو',
        'very_good' => 'بسیار خوب',
        'good' => 'خوب',
        'acceptable' => 'قابل قبول',
    ];
    $conditionKey = $condition ?? '';
    $conditionLabel = $conditionLabels[$conditionKey] ?? 'نامشخص';
@endphp

<span class="condition-badge condition-{{ $conditionKey ?: 'unknown' }}">
    <i class="fa-solid fa-bookmark"></i>
    {{ $conditionLabel }}
</span>

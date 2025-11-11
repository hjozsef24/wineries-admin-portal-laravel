@php
    $months = config('formdata.months');

    $daysStart = collect(range(1, 30))->map(fn($d) => ['value' => $d, 'name' => $d])->toArray();
    $daysEnd = collect(range(1, 31))->map(fn($d) => ['value' => $d, 'name' => $d])->toArray();

    $prefix = $prefix ?? 'season';
    $startMonth = $startMonth ?? null;
    $startDay = $startDay ?? null;
    $endMonth = $endMonth ?? null;
    $endDay = $endDay ?? null;
@endphp

<div class="season-picker__wrapper {{ $extra_classes }}">
    @if (!empty($title))
        <p>{{ $title }}</p>
    @endif

    <div class="season-picker__inputs">
        @include('partials.forms.controls.custom-dropdown', [
            'select_name' => "{$prefix}[start_month]",
            'options' => $months,
            'selected' => $startMonth,
            'placeholder' => 'Hónap',
        ])

        @include('partials.forms.controls.custom-dropdown', [
            'select_name' => "{$prefix}[start_day]",
            'options' => $daysStart,
            'selected' => $startDay,
            'placeholder' => 'Nap',
        ])

        @include('partials.forms.controls.custom-dropdown', [
            'select_name' => "{$prefix}[end_month]",
            'options' => $months,
            'selected' => $endMonth,
            'placeholder' => 'Hónap',
        ])
        @include('partials.forms.controls.custom-dropdown', [
            'select_name' => "{$prefix}[end_day]",
            'options' => $daysEnd,
            'selected' => $endDay,
            'placeholder' => 'Nap',
        ])
    </div>
</div>

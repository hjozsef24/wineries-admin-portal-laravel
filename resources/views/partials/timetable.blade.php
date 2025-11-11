@php
    $days = config('formdata.days');
    $value = $value ?? [];
@endphp

<div class="timetable__wrapper {{ $extra_classes }}">
    @foreach ($days as $key => $label)
        @php
            $dayData = $value[$key] ?? [];
            $dayData = array_merge(['closed' => false, 'open' => null, 'close' => null], $dayData);
        @endphp
        <div class="timetable__row">
            <div class="timetable__column">
                <p>{{ $label }}</p>
            </div>
            <div class="timetable__column">
                @include('partials.forms.controls.input', [
                    'name' => $name . '[' . $key . '][closed]',
                    'type' => 'checkbox',
                    'label' => 'Zárva',
                    'extra_classes' => 'input__group--checkbox',
                    'value' => 1,
                    'checked' => $dayData['closed'] ?? false,
                ])

                <input type="time" class="form-control opening-hours-open"
                    name="{{ $name }}[{{ $key }}][open]" value="{{ $dayData['open'] }}"
                    {{ $dayData['closed'] ? 'disabled' : '' }}>
                <input type="time" class="form-control opening-hours-close"
                    name="{{ $name }}[{{ $key }}][close]" value="{{ $dayData['close'] }}"
                    {{ $dayData['closed'] ? 'disabled' : '' }}>
            </div>
        </div>
    @endforeach
</div>

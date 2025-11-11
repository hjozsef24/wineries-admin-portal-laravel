@php
    $tourOptions = config('formdata.tourOptions');
@endphp

<div class="mt-3">
    @foreach ($tourOptions as $key => $option)
        @include('partials.forms.controls.input', [
            'name' => $name . "[tour_options][{$key}][is_active][]",
            'type' => 'checkbox',
            'label' => $option,
            'extra_classes' => 'input__group--checkbox',
            'value' => 1,
            'checked' => !empty($data['tour_options'][$key]['is_active']),
        ])

        @include('partials.forms.controls.input', [
            'name' => $name . "[tour_options][{$key}][number_of_participants]",
            'type' => 'text',
            'label' => 'Lehetséges résztvevők száma',
            'extra_classes' => 'mt-2 mb-4',
            'value' => $data['tour_options'][$key]['number_of_participants'] ?? '',
        ])
    @endforeach
</div>

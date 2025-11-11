@include('partials.forms.controls.input', [
    'name' => $name . '[is_active]',
    'type' => 'checkbox',
    'label' => 'Aktív?',
    'extra_classes' => 'input__group--checkbox js-is-active-checkbox',
    'value' => 1,
    'checked' => !empty($data['is_active']),
])

@if (!empty($withParticipants))
    @include('partials.forms.controls.input', [
        'name' => $name . '[number_of_participants]',
        'label' => 'Lehetséges résztvevők száma',
        'type' => 'text',
        'value' => $data['number_of_participants'] ?? '',
        'attributes' => "readonly class='js-participants-input'",
        'extra_classes' => 'mt-2',
    ])
@endif

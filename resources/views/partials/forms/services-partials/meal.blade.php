<div class="services__meal-checkboxes__wrapper">
    @include('partials.forms.controls.input', [
        'name' => $name . '[options][warm_kitchen]',
        'type' => 'checkbox',
        'label' => 'Meleg konyha',
        'extra_classes' => 'input__group--checkbox',
        'attributes' => 'class=js-warm-kitchen-checkbox',
        'value' => 1,
        'checked' => !empty($data['options']['warm_kitchen']),
    ])

    @include('partials.forms.controls.input', [
        'name' => $name . '[options][warm_ordered]',
        'type' => 'checkbox',
        'label' => 'Meleg étkezési lehetőség előzetes megrendeléssel',
        'extra_classes' => 'input__group--checkbox',
        'attributes' => 'class=js-warm-ordered-checkbox',
        'value' => 1,
        'checked' => !empty($data['options']['warm_ordered']),
    ])

    @include('partials.forms.controls.input', [
        'name' => $name . '[options][cold_kitchen]',
        'type' => 'checkbox',
        'label' => 'Hideg konyha (borkorcsolya, hidegtálak)',
        'extra_classes' => 'input__group--checkbox mt-3',
        'attributes' => 'class=js-cold-kitchen-checkbox',
        'value' => 1,
        'checked' => !empty($data['options']['cold_kitchen']),
    ])
</div>

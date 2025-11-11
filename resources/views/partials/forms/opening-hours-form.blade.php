@php $languages = config('formdata.languages'); @endphp

<form action="{{ $action }}" method="POST" class="form form__opening-hours">
    @csrf

    @include('partials.forms.controls.input', [
        'name' => 'temporarily_closed',
        'type' => 'checkbox',
        'label' => 'A pincészet jelenleg nem fogad vendégeket',
        'extra_classes' => 'input__group--checkbox',
        'attributes' => 'class="js-is-temporarily-closed"',
        'checked' => $data?->temporarily_closed,
    ])

    @include('partials.forms.controls.input', [
        'name' => 'occasional_only',
        'type' => 'checkbox',
        'label' => 'Vendégfogadás csak eseti jelleggel, egyeztetés alapján',
        'extra_classes' => 'input__group--checkbox',
        'value' => 'occasional_only',
        'attributes' => 'class="js-is-occasional-only"',
        'checked' => $data?->occasional_only,
    ])

    <div class="js-checkbox-list-wrapper">
        <div class="input__group js-input-group js-input-group-languages">
            <label>Kérjük, jelölje meg, milyen idegen nyelven fogadnak vendégeket</label>
            <button type="button" class="btn btn--secondary js-open-languages-list-modal">Lista megnyitása</button>
        </div>

        <div class="js-chips-container chips__wrapper"></div>

        @component('modals.general-modal', [
            'extra_classes' => 'js-languages-list-modal js-checkbox-list-modal modal__languages-list',
            'title' => 'Nyelvek listája',
        ])
            @foreach ($languages as $i => $language)
                @include('partials.forms.controls.input', [
                    'name' => 'languages',
                    'type' => 'checkbox',
                    'label' => $language,
                    'extra_classes' => 'input__group--checkbox',
                    'value' => $i,
                    'checked' => in_array($i, $data?->languages ?? []),
                ])
            @endforeach

            @include('partials.forms.controls.input', [
                'name' => 'other_language',
                'type' => 'text',
                'label' => 'Egyéb nyelvek',
                'extra_classes' => 'mt-2',
                'attributes' => "class='disabled js-other-language-input'",
                'value' => old('other_language', $data->other_language ?? false),
            ])
        @endcomponent
    </div>

    <div class="input__group js-input-group">
        <label>Szezonális a nyitvatartás?</label>
        @include('partials.forms.controls.radio-button-group', [
            'name' => 'is_seasonal',
            'value' => old('is_seasonal', $data?->is_seasonal ?? false),
            'labelTrue' => 'Igen',
            'labelFalse' => 'Nem',
        ])
    </div>

    @include('partials.season-picker', [
        'prefix' => 'main_season',
        'startMonth' => $data->main_season['start_month'] ?? null,
        'startDay' => $data->main_season['start_day'] ?? null,
        'endMonth' => $data->main_season['end_month'] ?? null,
        'endDay' => $data->main_season['end_day'] ?? null,
        'title' => 'Főszezon',
        'extra_classes' => 'js-input-group js-seasonal-component ' . (!$data?->is_seasonal ? 'd-none' : ''),
    ])

    @include('partials.timetable', [
        'name' => 'opening_hours_season',
        'value' => old('opening_hours_season', $data->opening_hours_season ?? []),
        'extra_classes' => 'js-input-group',
    ])

    <div class="out-of-season__wrapper js-seasonal-component {{ !$data?->is_seasonal ? 'd-none' : '' }}">
        @include('partials.season-picker', [
            'prefix' => 'out_of_season',
            'startMonth' => $data->out_of_season['start_month'] ?? null,
            'startDay' => $data->out_of_season['start_day'] ?? null,
            'endMonth' => $data->out_of_season['end_month'] ?? null,
            'endDay' => $data->out_of_season['end_day'] ?? null,
            'title' => 'Szezonon kívül',
            'extra_classes' => 'js-input-group',
        ])

        @include('partials.timetable', [
            'name' => 'opening_hours_out_of_season',
            'value' => old('opening_hours_out_of_season', $data->opening_hours_out_of_season ?? []),
            'extra_classes' => 'js-input-group',
        ])
    </div>

    <div class="input__group js-input-group">
        <label>Előzetes bejelentkezés szükséges-e?</label>
        @include('partials.forms.controls.radio-button-group', [
            'name' => 'is_registration_advanced',
            'value' => old('is_registration_advanced', $data->is_registration_advanced ?? false),
            'labelTrue' => 'Igen',
            'labelFalse' => 'Nem',
        ])
    </div>

    @include('partials.forms.controls.textarea', [
        'name' => 'comment_hu',
        'label' => 'Megjegyzés',
        'placeholder' => '',
        'helper' => 'Maximum 300 karakter',
        'value' => old('comment_hu', $data->comment_hu ?? ''),
        'attributes' => 'maxlength=300 class="shorter"',
    ])

    @include('partials.forms.controls.textarea', [
        'name' => 'comment_en',
        'label' => 'Megjegyzés angolul',
        'placeholder' => '',
        'helper' => 'Maximum 300 karakter',
        'value' => old('comment_en', $data->comment_en ?? ''),
        'attributes' => 'maxlength=300 class="shorter"',
    ])

    @include('partials.forms.controls.submit')
</form>

<form action="{{ $action }}" method="POST" enctype="multipart/form-data"
    class="form form__basic-data">
    @csrf

    <div class="input__group__wrapper">
        @include('partials.forms.controls.input', [
            'name' => 'company',
            'label' => 'Cégnév*',
            'placeholder' => '',
            'helper' => $errors->first('company'),
            'extra_classes' => $errors->has('company') ? 'has-error' : '',
            'value' => old('company', $data?->company ?? ''),
        ])

        @include('partials.forms.controls.input', [
            'name' => 'oenologist',
            'label' => 'Borász neve',
            'placeholder' => '',
            'value' => old('oenologist', $data?->oenologist ?? ''),
        ])

        @include('partials.forms.controls.input', [
            'name' => 'winery_hu',
            'label' => 'Pincészet használatos neve',
            'placeholder' => '',
            'value' => old('winery_hu', $data?->winery_hu ?? ''),
        ])

        @include('partials.forms.controls.input', [
            'name' => 'winery_en',
            'label' => 'Pincészet használatos angol neve',
            'placeholder' => '',
            'value' => old('winery_en', $data?->winery_en ?? ''),
        ])
    </div>

    <div class="input__group__wrapper three-columns">
        @include('partials.forms.controls.input', [
            'name' => 'established',
            'type' => 'number',
            'label' => 'Alapítás éve*',
            'placeholder' => '',
            'attributes' => 'min=1',
            'helper' => $errors->first('established'),
            'extra_classes' => $errors->has('established') ? 'has-error' : '',
            'value' => old('established', $data?->established ?? ''),
        ])

        @include('partials.forms.controls.input', [
            'name' => 'annual_products',
            'type' => 'number',
            'label' => 'Éves átlag bortermelés (palackban)',
            'placeholder' => '',
            'helper' => 'Csak egész szám adható meg, pl.: 10000',
            'attributes' => 'min=1',
            'value' => old('annual_products', $data?->annual_products ?? ''),
        ])

        @include('partials.forms.controls.input', [
            'name' => 'plantations_size',
            'type' => 'number',
            'label' => 'Ültetvények összmérete (ha)',
            'placeholder' => '',
            'helper' => 'Csak szám adható meg. Nem egész szám esetén a tizedesvesszőt ponttal jelöljék, pl.: 3.5!',
            'attributes' => 'min=1, step=.1',
            'value' => old('plantations_size', $data?->plantations_size ?? ''),
        ])
    </div>

    <div class="js-checkbox-list-wrapper">
        <div class="input__group">
            <label>Borok</label>
            <button type="button" class="btn btn--secondary js-open-wines-list-modal">
                Borok listájának megnyitása
            </button>
        </div>

        <div class="js-chips-container chips__wrapper"></div>

        @component('modals.general-modal', [
            'extra_classes' => 'js-wines-list-modal js-checkbox-list-modal',
            'title' => 'Borok listája',
        ])
            @foreach ($wines as $category => $wineItems)
                @include('partials.accordion', [
                    'title' => $category,
                    'accordion_id' => 'accordion-' . Str::slug($category),
                    'extra_classes' => '',
                    'body' => view('partials.forms.controls.checkbox-list', [
                        'type' => 'selected_wines',
                        'accordion_id' => 'accordion-' . Str::slug($category),
                        'items' => $wineItems,
                        'selected' => $data?->selected_wines,
                    ]),
                ])
            @endforeach
        @endcomponent
    </div>


    <div>
        <p class="label">Termesztési mód</p>

        <div class="input__group--checkboxes">
            @include('partials.forms.controls.input', [
                'name' => 'cultivation_methods',
                'type' => 'checkbox',
                'label' => 'Hagyományos',
                'extra_classes' => 'input__group--checkbox',
                'value' => 'conventional',
                'checked' => in_array('conventional', $data?->cultivation_methods ?? []),
            ])

            @include('partials.forms.controls.input', [
                'name' => 'cultivation_methods',
                'type' => 'checkbox',
                'label' => 'Organikus (bio)',
                'extra_classes' => 'input__group--checkbox',
                'value' => 'organic',
                'checked' => in_array('organic', $data?->cultivation_methods ?? []),
            ])

            @include('partials.forms.controls.input', [
                'name' => 'cultivation_methods',
                'type' => 'checkbox',
                'label' => 'Biodinamikus',
                'extra_classes' => 'input__group--checkbox',
                'value' => 'biodynamic',
                'checked' => in_array('biodynamic', $data?->cultivation_methods ?? []),
            ])
        </div>
    </div>

    @include('partials.forms.controls.file-upload', [
        'name' => 'cultivation_certificate',
        'isImage' => false,
        'previewUrl' => $data?->cultivation_certificate,
        'extra_classes' => 'd-none js-cultivation-certification',
        'label' => 'Kérjük, töltse fel az organikus (bio) / biodinamikus művelés igazoló dokumentumait',
        'helper' => 'Csak .jpg, .jpeg, .png, .pdf kiterjesztésű fájl tölthető fel, max. 10MB',
    ])

    @include('partials.forms.controls.textarea', [
        'name' => 'introduction_hu',
        'label' => 'Borász vagy pincészet arcának személyes bemutatkozása magyarul',
        'placeholder' => '',
        'helper' =>
            'Maximum 1000 karakter, 3-4 mondatban a borász vagy birtokigazgató fogalmazza meg, ami számára fontos (lehet birtok bemutatása, borvidék bemutatása, misszió, visszaemlékezés, történetmesélés)',
        'value' => old('introduction_hu', $data?->introduction_hu ?? ''),
    ])

    @include('partials.forms.controls.textarea', [
        'name' => 'introduction_en',
        'label' => 'Borász vagy pincészet arcának személyes bemutatkozása angolul',
        'placeholder' => '',
        'helper' =>
            'Maximum 1000 karakter, 3-4 mondatban a borász vagy birtokigazgató fogalmazza meg, ami számára fontos (lehet birtok bemutatása, borvidék bemutatása, misszió, visszaemlékezés, történetmesélés)',
        'value' => old('introduction_en', $data?->introduction_en ?? ''),
    ])

    @include('partials.forms.controls.input', [
        'name' => 'video_url',
        'type' => 'url',
        'label' => 'Videó a pincészetről',
        'placeholder' => 'YouTube URL',
        'value' => old('video_url', $data?->video_url ?? ''),
    ])

    @include('partials.forms.controls.file-upload', [
        'name' => 'logo',
        'previewUrl' => $data?->logo,
        'isImage' => true,
        'multiple' => false,
        'label' => 'Céglogó',
        'helper' => 'Csak .jpg, .jpeg, .png kiterjesztésű fájl tölthető fel, max. 2MB.',
    ])

    @include('partials.forms.controls.file-upload', [
        'name' => 'thumbnail',
        'previewUrl' => $data?->thumbnail,
        'isImage' => true,
        'multiple' => false,
        'label' => 'Kiemelt kép (indexkép)',
        'helper' => 'Csak .jpg, .jpeg, .png kiterjesztésű fájl tölthető fel, max. 2MB.',
    ])

    @include('partials.forms.controls.file-upload', [
        'name' => 'gallery',
        'previewUrl' => $data?->gallery,
        'multiple' => true,
        'isImage' => true,
        'label' => 'Galéria képek (pl.: birtokfotók, pince, szőlő, munkavégzés)',
        'helper' => 'Csak .jpg, .jpeg, .png kiterjesztésű fájl tölthető fel, max. 5db, darabonként 2MB.',
    ])

    @include('partials.forms.controls.submit')
</form>

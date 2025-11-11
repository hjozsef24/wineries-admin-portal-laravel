<form action="{{ $action }}" method="POST" class="form form__location">
    @csrf

    @if ($wineCountries)
        @include('partials.forms.controls.custom-dropdown', [
            'select_name' => 'wine_country_id',
            'options' => $wineCountries,
            'selected' => old('wine_country_id', $location->wine_country_id ?? null),
            'placeholder' => 'Kérjük, válasszon egyet',
            'label' => 'Borvidék*',
            'extra_classes' => $errors->has('wine_country_id') ? 'has-error' : '',
            'helper' =>
                'Amennyiben pincészetének több borászati- illetve látogatóközpontja van, töltsön ki több adatlapot.',
            'error' => $errors->first('wine_country_id'),
        ])
    @endif

    <div class="input__group__wrapper always-visible">
        @include('partials.forms.controls.input', [
            'name' => 'address',
            'label' => 'Látogatóközpont címe*',
            'placeholder' => 'Pl.: 1051 Budapest, Deák Ferenc tér 1.',
            'value' => old('address', $location->address ?? ''),
            'helper' =>
                'Amennyiben a pincészet nem rendelkezik látogatóközponttal, kérjük a birtokközpont címét adja meg.',
            'attributes' => 'class="js-address-input"',
            'extra_classes' => $errors->has('address') ? 'has-error' : '',
            'error' => $errors->first('address'),
        ])

        @include('partials.forms.controls.input', [
            'name' => 'coordinates',
            'label' => 'GPS koordináták',
            'placeholder' => 'Pl.: 47.496989, 19.053431',
            'value' => old('coordinates', $location->coordinates ?? ''),
            'helper' => ' Vesszővel elválasztva: szélesség, hosszúság',
            'attributes' => 'class="js-coordinates-input"',
        ])
    </div>

    @include('partials.google-map', [
        'coordinates' => $location->coordinates ?? null,
        'address' => $location->address ?? null,
    ])

    @include('partials.forms.controls.submit')
</form>

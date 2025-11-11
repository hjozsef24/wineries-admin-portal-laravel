@php
    $countries = config('formdata.countries');
    $wineRoutes = config('formdata.wineRoutes');
@endphp

<form action="{{ $action }}" method="POST" class="form form__statistics">
    @csrf

    <p><strong>Csak az MTÜ számára látható tartalmak</strong></p>

    @include('partials.forms.controls.input', [
        'name' => 'all_guests',
        'type' => 'number',
        'placeholder' => 'Pl.: 5000',
        'label' => 'Összes vendégszám 2019-ban (fő)',
        'value' => old('all_guests', $data->all_guests ?? ''),
    ])

    <div class="input__group__wrapper">
        @include('partials.forms.controls.input', [
            'name' => 'hungarian_guests',
            'type' => 'number',
            'placeholder' => 'Pl.: 60',
            'label' => 'Magyar vendégek aránya %-ban',
            'value' => old('hungarian_guests', $data->hungarian_guests ?? ''),
        ])

        @include('partials.forms.controls.input', [
            'name' => 'foreign_guests',
            'type' => 'number',
            'placeholder' => 'Pl.: 40',
            'label' => 'Külföldi vendégek aránya %-ban',
            'value' => old('foreign_guests', $data->foreign_guests ?? ''),
        ])
    </div>

    @include('partials.forms.controls.input', [
        'name' => 'guests_from_capital',
        'type' => 'number',
        'placeholder' => 'Pl.: 50',
        'label' => 'Fővárosi vendégek aránya a magyar vendégeken belül %-ban',
        'value' => old('guests_from_capital', $data->guests_from_capital ?? ''),
    ])

    @include('partials.forms.controls.input', [
        'name' => 'overnight_guests',
        'type' => 'number',
        'placeholder' => 'Pl.: 2400',
        'label' => 'Szállóvendégek száma 2019-ban (fő)',
        'value' => old('overnight_guests', $data->overnight_guests ?? ''),
        'helper' => 'Kitöltendő, ha a pincészet rendelkezik saját szállással',
    ])

    <div class="input__group__wrapper">
        @include('partials.forms.controls.input', [
            'name' => 'hungarian_overnight_guests',
            'type' => 'number',
            'placeholder' => 'Pl.: 60',
            'helper' => 'Kitöltendő, ha a pincészet rendelkezik saját szállással',
            'label' => 'Magyar szállóvendégek aránya %-ban',
            'value' => old('hungarian_overnight_guests', $data->hungarian_overnight_guests ?? ''),
        ])

        @include('partials.forms.controls.input', [
            'name' => 'foreign_overnight_guests',
            'type' => 'number',
            'placeholder' => 'Pl.: 40',
            'helper' => 'Kitöltendő, ha a pincészet rendelkezik saját szállással',
            'label' => 'Külföldi szállóvendégek aránya %-ban',
            'value' => old('foreign_overnight_guests', $data->foreign_overnight_guests ?? ''),
        ])
    </div>

    <div>
        @foreach (range(0, 4) as $i)
            @include('partials.forms.controls.custom-dropdown', [
                'select_name' => "foreign_sending_markets[$i][country]",
                'label' => $i === 0 ? 'Top 5 külföldi piac a vendégek számát tekintve' : null,
                'options' => $countries,
                'selected' => $data->foreign_sending_markets[$i]['country'] ?? null,
                'extra_classes' => 'mb-3',
                'placeholder' => 'Kérjük válasszon',
            ])

            @include('partials.forms.controls.input', [
                'label' => '',
                'extra_classes' => 'd-none mb-3',
                'name' => "foreign_sending_markets[$i][other]",
                'value' => $data->foreign_sending_markets[$i]['other'] ?? '',
            ])
        @endforeach
    </div>

    <div>
        <div class="input__group js-input-group">
            <label>Tagja-e borvidéki borútnak?</label>
            @include('partials.forms.controls.radio-button-group', [
                'name' => 'is_member_of_wine_route',
                'value' => old('is_member_of_wine_route', $data->is_member_of_wine_route ?? false),
                'labelTrue' => 'Igen',
                'labelFalse' => 'Nem',
            ])
        </div>

        <div class="js-other-wine-route">
            @include('partials.forms.controls.custom-dropdown', [
                'select_name' => 'wine_routes',
                'options' => $wineRoutes,
                'selected' => null,
                'extra_classes' => 'mt-3',
                'placeholder' => 'Kérjük válasszon',
                'selected' => old('wine_routes', $data->wine_routes ?? null),
            ])

            @include('partials.forms.controls.input', [
                'label' => '',
                'extra_classes' => 'd-none mb-3',
                'attributes' => 'class=js-other-wine-route',
                'name' => 'other_wine_route',
                'value' => $data->other_wine_route ?? '',
            ])
        </div>
    </div>

    <div class="input__group__wrapper">
        @include('partials.forms.controls.input', [
            'name' => 'domestic_sales',
            'type' => 'number',
            'placeholder' => 'Pl.: 60',
            'label' => 'Belföldi értékesítés aránya %-ban',
            'value' => old('domestic_sales', $data->domestic_sales ?? ''),
        ])

        @include('partials.forms.controls.input', [
            'name' => 'foreign_sales',
            'type' => 'number',
            'placeholder' => 'Pl.: 40',
            'label' => 'Külföldi értékesítés (export) aránya %-ban',
            'value' => old('foreign_sales', $data->foreign_sales ?? ''),
        ])
    </div>

    <div>
        @foreach (range(0, 4) as $i)
            @include('partials.forms.controls.custom-dropdown', [
                'select_name' => "export_markets[$i][country]",
                'label' => $i === 0 ? 'Top 5 exportpiac sorrendben' : '',
                'options' => $countries,
                'selected' => null,
                'extra_classes' => 'mb-3',
                'placeholder' => 'Kérjük válasszon',
                'selected' => $data->export_markets[$i]['country'] ?? null,
            ])

            @include('partials.forms.controls.input', [
                'label' => '',
                'extra_classes' => 'd-none mb-3',
                'name' => "export_markets[$i][other]",
                'value' => $data->export_markets[$i]['other'] ?? '',
            ])
        @endforeach
    </div>

    @include('partials.forms.controls.submit')
</form>

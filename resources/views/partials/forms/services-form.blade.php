<form action="{{ $action }}" method="POST" class="form form__services">
    @csrf

    @include('partials.accordion', [
        'title' => 'Vezetett borkóstoló',
        'accordion_id' => 'guided_wine_tasting',
        'extra_classes' => 'bigger',
        'body' => view('partials.forms.services-partials.is-active', [
            'withParticipants' => true,
            'name' => 'guided_wine_tasting',
            'data' => $data?->guided_wine_tasting,
        ]),
    ])

    @include('partials.accordion', [
        'title' => 'Étkezés',
        'accordion_id' => 'meal',
        'extra_classes' => 'bigger',
        'body' =>
            view('partials.forms.services-partials.is-active', [
                'withParticipants' => true,
                'name' => 'meal',
                'data' => $data?->meal,
            ])->render() .
            view('partials.forms.services-partials.meal', [
                'name' => 'meal',
                'data' => $data?->meal,
            ])->render(),
    ])

    @include('partials.accordion', [
        'title' => 'Pincetúra',
        'accordion_id' => 'cellar_tour',
        'extra_classes' => 'bigger',
        'body' => view('partials.forms.services-partials.is-active', [
            'withParticipants' => true,
            'name' => 'cellar_tour',
            'data' => $data?->cellar_tour,
        ]),
    ])

    @include('partials.accordion', [
        'title' => 'Dűlőtúra',
        'accordion_id' => 'vineyard_tour',
        'extra_classes' => 'bigger',
        'body' =>
            view('partials.forms.services-partials.is-active', [
                'withParticipants' => true,
                'name' => 'vineyard_tour',
                'data' => $data?->vineyard_tour,
            ])->render() .
            view('partials.forms.services-partials.vineyard-tour', [
                'name' => 'vineyard_tour',
                'data' => $data?->vineyard_tour,
            ])->render(),
    ])

    @include('partials.accordion', [
        'title' => 'Saját szállás',
        'accordion_id' => 'own_accomodation',
        'extra_classes' => 'bigger',
        'body' => view('partials.forms.services-partials.is-active', [
            'withParticipants' => true,
            'name' => 'own_accomodation',
            'data' => $data?->own_accomodation,
        ]),
    ])

    @include('partials.accordion', [
        'title' => 'Rendezvényhelyszín',
        'accordion_id' => 'event_venue',
        'extra_classes' => 'bigger',
        'body' => view('partials.forms.services-partials.is-active', [
            'withParticipants' => true,
            'name' => 'event_venue',
            'data' => $data?->event_venue,
        ]),
    ])

    @include('partials.accordion', [
        'title' => 'Bankkártyás fizetés',
        'accordion_id' => 'bank_card_payment',
        'extra_classes' => 'bigger',
        'body' => view('partials.forms.services-partials.is-active', [
            'name' => 'bank_card_payment',
            'data' => $data?->bank_card_payment,
        ]),
    ])

    @include('partials.accordion', [
        'title' => 'SZÉP kártyás fizetés',
        'accordion_id' => 'szep_card_payment',
        'extra_classes' => 'bigger',
        'body' => view('partials.forms.services-partials.is-active', [
            'name' => 'szep_card_payment',
            'data' => $data?->szep_card_payment,
        ]),
    ])

    @include('partials.accordion', [
        'title' => 'Wi-Fi',
        'accordion_id' => 'wifi',
        'extra_classes' => 'bigger',
        'body' => view('partials.forms.services-partials.is-active', [
            'name' => 'wifi',
            'data' => $data?->wifi,
        ]),
    ])

    @include('partials.accordion', [
        'title' => 'Saját parkoló',
        'accordion_id' => 'own_parking',
        'extra_classes' => 'bigger',
        'body' => view('partials.forms.services-partials.is-active', [
            'name' => 'own_parking',
            'data' => $data?->own_parking,
        ]),
    ])

    @include('partials.accordion', [
        'title' => 'Akadálymentes',
        'accordion_id' => 'barrier_free',
        'extra_classes' => 'bigger',
        'body' => view('partials.forms.services-partials.is-active', [
            'name' => 'barrier_free',
            'data' => $data?->barrier_free,
        ]),
    ])

    @include('partials.forms.controls.submit')
</form>

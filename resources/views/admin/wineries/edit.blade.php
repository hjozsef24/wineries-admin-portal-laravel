@php
    $pageTitle = $user->winery_name . ' ' . 'szerkesztése';
@endphp

@extends('layouts.app-auth')
@section('title', $pageTitle)

@section('content')
    @include('partials.alerts')

    @include('partials.button', [
        'title' => 'Vissza a borászatokhoz',
        'url' => route('admin.wineries.index'),
        'type' => 'text',
        'icon' => asset('images/icons/chevron-reverse.svg'),
        'extra_classes' => 'reverse',
    ])

    @include('partials.tabs', [
        'tabs' => [
            [
                'id' => 'basicData',
                'label' => 'Alapadatok',
                'view' => 'partials.forms.basic-data-form',
                'data' => [
                    'data' => $user->basicData,
                    'wines' => $wines,
                    'action' => route('admin.wineries.basicData.update', $user),
                ],
            ],
            [
                'id' => 'location',
                'label' => 'Elhelyezkedés',
                'view' => 'partials.forms.location-form',
                'data' => [
                    'location' => $user->location,
                    'wineCountries' => $wineCountries,
                    'action' => route('admin.wineries.location.update', $user),
                ],
            ],
            [
                'id' => 'openingHours',
                'label' => 'Nyitvatartás',
                'view' => 'partials.forms.opening-hours-form',
                'data' => [
                    'data' => $user->openingHours,
                    'action' => route('admin.wineries.openingHours.update', $user),
                ],
            ],
            [
                'id' => 'contacts',
                'label' => 'Elérhetőségek',
                'view' => 'partials.forms.contact-form',
                'data' => [
                    'data' => $user->contact,
                    'action' => route('admin.wineries.contact.update', $user),
                ],
            ],
            [
                'id' => 'services',
                'label' => 'Szolgáltatások',
                'view' => 'partials.forms.services-form',
                'data' => [
                    'data' => $user->services,
                    'action' => route('admin.wineries.services.update', $user),
                ],
            ],
            [
                'id' => 'statistics',
                'label' => 'Statisztikák',
                'view' => 'partials.forms.statistics-form',
                'data' => [
                    'data' => $user->statistics,
                    'action' => route('admin.wineries.statistics.update', $user),
                ],
            ],
            [
                'id' => 'finalizing',
                'label' => 'Véglegesítés',
                'view' => 'partials.forms.finalizing-form',
                'data' => [
                    'isFinalized' => $user->is_finalized,
                    'action' => route('admin.wineries.finalizing.update', $user),
                ],
            ],
        ],
    ])

@endsection

@section('scripts')
    <script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.api_key') }}"></script>

    @vite('resources/js/components/cultivationMethods.js')
    @vite('resources/js/components/customAccordion.js')
    @vite('resources/js/components/customDropdown.js')
    @vite('resources/js/components/defaultFormControls.js')
    @vite('resources/js/components/googleMaps.js')
    @vite('resources/js/components/handleTabs.js')
    @vite('resources/js/components/languagesModal.js')
    @vite('resources/js/components/openingHoursFormControls.js')
    @vite('resources/js/components/removeUploadedFile.js')
    @vite('resources/js/components/renderChipsFromCheckboxes.js')
    @vite('resources/js/components/servicesFormControl.js')
    @vite('resources/js/components/statisticsFormControl.js')
    @vite('resources/js/components/timeTable.js')
    @vite('resources/js/components/wineListModal.js')
@endsection

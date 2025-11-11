@extends('layouts.app-auth')
@section('title', 'Nyitvatartás')

@section('content')
    @include('partials.alerts', [
        'message' => session('success'),
        'type' => 'success',
    ])

    @include('partials.forms.opening-hours-form', ['action' => route('profile.openingHours.store')])
@endsection

@section('scripts')
    @vite('resources/js/components/languagesModal.js')
    @vite('resources/js/components/timeTable.js')
    @vite('resources/js/components/customDropdown.js')
    @vite('resources/js/components/openingHoursFormControls.js')
    @vite('resources/js/components/renderChipsFromCheckboxes.js')
@endsection

@extends('layouts.app-auth')
@section('title', 'Alapadatok')

@section('content')
    @include('partials.alerts', [
        'message' => session('success'),
        'type' => 'success',
    ])

    @include('partials.forms.basic-data-form', ['action' => route('profile.basicData.store')])
@endsection

@section('scripts')
    @vite('resources/js/components/customAccordion.js')
    @vite('resources/js/components/renderChipsFromCheckboxes.js')
    @vite('resources/js/components/wineListModal.js')
    @vite('resources/js/components/cultivationMethods.js')
    @vite('resources/js/components/removeUploadedFile.js')
@endsection

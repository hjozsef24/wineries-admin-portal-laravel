@extends('layouts.app-auth')
@section('title', 'Szolgáltatások')

@section('content')
    @include('partials.alerts', [
        'message' => session('success'),
        'type' => 'success',
    ])

    @include('partials.forms.services-form', ['action' => route('profile.services.store')])
@endsection

@section('scripts')
    @vite('resources/js/components/customAccordion.js')
    @vite('resources/js/components/servicesFormControl.js')
@endsection

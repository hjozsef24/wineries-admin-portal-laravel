@extends('layouts.app-auth')
@section('title', 'Elhelyezkedés')

@section('content')
    @include('partials.alerts')
    @include('partials.forms.location-form', ['action' => route('profile.location.store')])
@endsection

@section('scripts')
    <script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.api_key') }}"></script>

    @vite('resources/js/components/customDropdown.js')
    @vite('resources/js/components/googleMaps.js')
@endsection

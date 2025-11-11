@extends('layouts.app-auth')
@section('title', 'Statisztikák')

@section('content')
    @include('partials.alerts', [
        'message' => session('success'),
        'type' => 'success',
    ])

    @include('partials.forms.statistics-form', ['action' => route('profile.statistics.store')])
@endsection

@section('scripts')
    @vite('resources/js/components/customDropdown.js')
    @vite('resources/js/components/statisticsFormControl.js')
@endsection

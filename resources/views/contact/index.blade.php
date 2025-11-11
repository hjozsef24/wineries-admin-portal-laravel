@extends('layouts.app-auth')
@section('title', 'Elérhetőségek')

@section('content')
    @include('partials.alerts', [
        'message' => session('success'),
        'type' => 'success',
    ])

    @include('partials.forms.contact-form', ['action' => route('profile.contact.store')])
@endsection

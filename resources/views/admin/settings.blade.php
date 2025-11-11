@extends('layouts.app-auth')
@section('title', 'Beállítások')
@section('body-class', 'template--admin-settings')

@section('content')
    @include('partials.alerts')
    @include('partials.forms.admin.auth.reset-password')
@endsection

@section('scripts')
    @vite('resources/js/components/passwordInputControls.js')
@endsection

@extends('layouts.app-auth')
@section('title', 'Borászat hozzáadása')

@section('content')
    @include('partials.alerts')
    @include('partials.forms.admin.auth.register', ['action' => route('admin.wineries.store')])
@endsection

@section('scripts')
    @vite('resources/js/components/passwordInputControls.js')
@endsection

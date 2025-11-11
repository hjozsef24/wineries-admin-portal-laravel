@extends('layouts.app-auth')
@section('title', 'Véglegesítés')

@section('content')
    @include('partials.alerts', [
        'message' => session('success'),
        'type' => 'success',
    ])

    @include('partials.forms.finalizing-form', ['action' => route('profile.finalizing.store')])

    @if (!empty($statuses))
        @include('partials.status-table', compact('statuses'))
    @endif


@endsection

@section('scripts')
@endsection

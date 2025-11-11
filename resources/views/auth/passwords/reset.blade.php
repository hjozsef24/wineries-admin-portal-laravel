@extends('layouts.app')
@section('title', 'Új jelszó beállítása')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-4 col-12">
                @include('partials.alerts')

                @include('partials.forms.auth.reset-password')

                @include('partials.button', [
                    'url' => route('login'),
                    'type' => 'secondary',
                    'extra_classes' => 'btn--back-to',
                    'title' => 'Vissza a belépéshez',
                ])
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    @vite('resources/js/components/passwordInputControls.js')
@endsection

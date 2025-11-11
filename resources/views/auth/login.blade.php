@extends('layouts.app')
@section('title', 'Borász belépés')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-4 col-12">
                @include('partials.forms.auth.login')

                @include('partials.button', [
                    'url' => route('register'),
                    'type' => 'secondary',
                    'extra_classes' => 'btn--go-to',
                    'title' => 'Regisztráció',
                    'icon' => asset('images/icons/arrow.svg'),
                ])
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    @vite('resources/js/components/passwordInputControls.js')
@endsection

@extends('layouts.app')
@section('title', 'Elfelejtett jelszó')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-4 col-12">
                @include('partials.forms.auth.forgotten-password')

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

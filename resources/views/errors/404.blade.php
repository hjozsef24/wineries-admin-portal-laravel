@php $layout = Auth::check() ? 'layouts.app-auth' : 'layouts.app'; @endphp

@extends($layout)

@section('title', 'Az oldal nem található')

@section('content')
    <div class="template--not-found">
        <img src="{{ asset('images/not-found-text.svg') }}" alt="not-found" class="ofi-contain-center-center not-found__image">

        <p>A keresett oldal nem található.</p>

        @include('partials.button', [
            'url' => route('profile.welcome'),
            'type' => 'secondary',
            'title' => 'Vissza a kezdőlapra',
            'icon' => asset('images/icons/arrow-red-bg.svg'),
        ])
    </div>
@endsection

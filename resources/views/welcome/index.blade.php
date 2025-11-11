@extends('layouts.app-auth')
@section('title', 'Üdvözlő oldal')

@section('content')
    @if ($content)
        <div class="text-wrapper">
            {!! $content !!}
        </div>
    @else
        <p>Üdvözlő oldal tartalma nem elérhető.</p>
    @endif
@endsection

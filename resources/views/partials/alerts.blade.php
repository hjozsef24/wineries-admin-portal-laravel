@php
    $flashTypes = ['success', 'error', 'warning', 'info'];
@endphp

@foreach ($flashTypes as $type)
    @if (session($type))
        <p class="alert alert--{{ $type }}">
            {{ session($type) }}
        </p>
    @endif
@endforeach

@if ($errors->any())
    @foreach ($errors->all() as $error)
        <p class="alert alert--error">
            {{ $error }}
        </p>
    @endforeach
@endif

@php $mainPageUrl = config('app.main_page_url'); @endphp

<div class="navigation__menu {{ $extra_classes ?? '' }}">
    <a href="{{ route('profile.welcome') }}" class="navigation__item">Profilom</a>

    <form action="{{ route('logout') }}" method="POST" class="form__logout">
        @csrf
        <button type="submit" class="btn btn--logout">Kijelentkezés</button>
    </form>

    @if (!empty($mainPageUrl))
        <a target="_blank" href="{{ $mainPageUrl }}" class="btn btn--{{ $button_type ?? 'primary' }}">Magyar Bor</a>
    @endif
</div>

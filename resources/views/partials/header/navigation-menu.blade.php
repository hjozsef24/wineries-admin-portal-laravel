@php $mainPageUrl = config('app.main_page_url'); @endphp

<div class="navigation__menu {{ $extra_classes ?? '' }}">
    <a href="{{ route('login') }}" class="navigation__item {{ isActiveRoute('login') ? 'is-active' : '' }}">Belépés</a>

    <a href="{{ route('register') }}"
        class="navigation__item {{ isActiveRoute('register') ? 'is-active' : '' }}">Regisztráció</a>

    @if (!empty($mainPageUrl))
        <a target="_blank" href="{{ $mainPageUrl }}" class="btn btn--{{ $button_type ?? 'primary' }}">Magyar Bor</a>
    @endif
</div>

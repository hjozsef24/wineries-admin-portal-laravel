<div class="navbar__wrapper">
    <a href="{{ route('profile.welcome') }}" class="header__logo">
        <img src="{{ asset('images/logos/logo.svg') }}" alt="Logo">
    </a>

    <a href="{{ route('profile.welcome') }}"
        class="navbar__item {{ isActiveRoute('profile.welcome') ? 'is-active' : '' }}">Kezdőlap</a>

    <a href="{{ route('profile.basicData.index') }}"
        class="navbar__item {{ isActiveRoute('profile.basicData.index') ? 'is-active' : '' }}">Alapadatok</a>

    <a href="{{ route('profile.location.index') }}"
        class="navbar__item {{ isActiveRoute('profile.location.index') ? 'is-active' : '' }}">Elhelyezkedés</a>

    <a href="{{ route('profile.openingHours.index') }}"
        class="navbar__item {{ isActiveRoute('profile.openingHours.index') ? 'is-active' : '' }}">Nyitvatartás</a>

    <a href="{{ route('profile.contact.index') }}"
        class="navbar__item {{ isActiveRoute('profile.contact.index') ? 'is-active' : '' }}">Elérhetőségek</a>

    <a href="{{ route('profile.services.index') }}"
        class="navbar__item {{ isActiveRoute('profile.services.index') ? 'is-active' : '' }}">Szolgáltatások</a>

    <a href="{{ route('profile.statistics.index') }}"
        class="navbar__item  {{ isActiveRoute('profile.statistics.index') ? 'is-active' : '' }}">Statisztikák</a>

    <a href="{{ route('profile.finalizing.index') }}"
        class="navbar__item  {{ isActiveRoute('profile.finalizing.index') ? 'is-active' : '' }}">Véglegesítés</a>

    @include('partials.forms.logout')
</div>

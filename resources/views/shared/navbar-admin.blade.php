<div class="navbar__wrapper">
    <a href="/" class="header__logo">
        <img src="{{ asset('images/logos/logo.svg') }}" alt="Logo">
    </a>

    <a href="{{ route('admin.dashboard') }}"
        class="navbar__item {{ isActiveRoute('admin.dashboard') ? 'is-active' : '' }}">Kezdőlap</a>

    <a href="{{ route('admin.wineries.index') }}"
        class="navbar__item  {{ isActiveRoute('admin.wineries.index') ? 'is-active' : '' }}">Borászatok</a>

    <a href="{{ route('admin.wineries.create') }}"
        class="navbar__item  {{ isActiveRoute('admin.wineries.create') ? 'is-active' : '' }}">Borászat hozzáadása</a>

    <a href="{{ route('admin.superadmins.index') }}"
        class="navbar__item  {{ isActiveRoute('admin.superadmins.index') ? 'is-active' : '' }}">Admin felhasználók</a>

    <a href="{{ route('admin.settings') }}"
        class="navbar__item  {{ isActiveRoute('admin.settings') ? 'is-active' : '' }}">Beállítások</a>

    @include('partials.forms.logout')
</div>

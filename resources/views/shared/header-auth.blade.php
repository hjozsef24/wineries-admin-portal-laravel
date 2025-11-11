<header class="is-scrolled">
    <div class="overlay"></div>

    <div class="header__main js-header-logo">
        @include('partials.header.logo')

        @include('partials.header.hamburger-menu')

        <div class="header__navigation js-mobile-menu">
            @include('partials.header.navigation-title')

            @if (Auth::check() && Auth::user()->role === 'superadmin')
                @include('shared.navbar-admin')
            @else
                @include('shared.navbar')
            @endif
        </div>
    </div>
</header>

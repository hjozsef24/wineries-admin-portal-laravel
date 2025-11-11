<header class="header-is-always-scrolled is-scrolled">
    <div class="overlay"></div>
    <div class="container mx-auto">
        <div class="row">
            <div class="col-12">
                <div class="header__main js-header-logo">
                    @include('partials.header.logo')

                    @include('partials.header.hamburger-menu')

                    <div class="header__navigation js-mobile-menu">
                        @include('partials.header.navigation-title')

                        @include('partials.header.event-application-navigation-menu', [
                            'button_type' => 'primary',
                        ])
                    </div>

                    @include('partials.header.event-application-navigation-menu', [
                        'extra_classes' => 'd-xl-flex d-none',
                        'button_type' => 'secondary',
                    ])
                </div>
            </div>
        </div>
    </div>
</header>

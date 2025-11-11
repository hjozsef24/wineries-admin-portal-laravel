<div class="password-requirements__wrapper">
    <div class="password-requirement js-minimum-length">
        <p>Legalább 8 karakter</p>

        <div class="image__wrapper">
            <img src="{{ asset('images/icons/checked.svg') }}" alt="checked" class="checked">
            <img src="{{ asset('images/icons/missing.svg') }}" alt="missing" class="missing">
        </div>
    </div>

    <div class="password-requirement js-has-uppercase">
        <p>Tartalmaz nagybetűt</p>

        <div class="image__wrapper">
            <img src="{{ asset('images/icons/checked.svg') }}" alt="checked" class="checked">
            <img src="{{ asset('images/icons/missing.svg') }}" alt="missing" class="missing">
        </div>
    </div>

    <div class="password-requirement js-has-lowercase">
        <p>Tartalmaz kisbetűt</p>

        <div class="image__wrapper">
            <img src="{{ asset('images/icons/checked.svg') }}" alt="checked" class="checked">
            <img src="{{ asset('images/icons/missing.svg') }}" alt="missing" class="missing">
        </div>
    </div>

    <div class="password-requirement js-has-number">
        <p>Tartalmaz számot</p>

        <div class="image__wrapper">
            <img src="{{ asset('images/icons/checked.svg') }}" alt="checked" class="checked">
            <img src="{{ asset('images/icons/missing.svg') }}" alt="missing" class="missing">
        </div>
    </div>
</div>

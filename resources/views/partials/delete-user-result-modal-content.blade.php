<div class="js-error d-none">
    <img src="{{ asset('images/icons/x-circle.svg') }}" alt="">
    <h4>Sikertelen törlés</h4>

    <p class="secondary-message">A felhasználót törlése nem sikerült, kérjük próbálja újra!</p>

    <div class="buttons__wrapper">
        <button class="btn btn--secondary js-reload-page">Bezárom</button>
    </div>
</div>

<div class="js-success d-none">
    <img src="{{ asset('images/icons/check-square-broken.svg') }}" alt="">
    <h4>Sikeres törlés</h4>

    <p class="secondary-message">A felhasználó törlése sikeres volt.</p>

    <div class="buttons__wrapper">
        <button class="btn btn--secondary js-reload-page">Bezárom</button>
    </div>
</div>

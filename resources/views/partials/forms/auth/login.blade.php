<form method="POST" action="{{ route('login') }}" class="form form__login">
    @csrf

    <h5>Borász belépés</h5>

    @include('partials.forms.controls.input', [
        'name' => 'email',
        'type' => 'email',
        'label' => '',
        'placeholder' => 'E-mail cím',
        'attributes' => '',
        'helper' => $errors->first('email'),
        'extra_classes' => $errors->has('email') ? 'has-error' : '',
        'value' => old('email', ''),
    ])

    @include('partials.forms.controls.password', [
        'name' => 'password',
        'type' => 'password',
        'label' => '',
        'placeholder' => 'Jelszó',
        'attributes' => 'class=js-password-input',
        'value' => old('password', ''),
    ])

    @include('partials.forms.controls.input', [
        'name' => 'remember',
        'type' => 'checkbox',
        'label' => 'Bejelentkezve maradok',
        'placeholder' => '',
        'helper' => '',
        'extra_classes' => 'input__group--checkbox remember-me__wrapper',
        'value' => null,
    ])

    @include('partials.forms.controls.submit', [
        'title' => 'Belépés',
    ])

    @if (Route::has('password.request'))
        @include('partials.button', [
            'url' => route('password.request'),
            'title' => 'Elfelejtette a jelszavát?',
            'type' => 'text',
        ])
    @endif
</form>

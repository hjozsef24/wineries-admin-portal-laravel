<form method="POST" action="{{ route('register') }}" class="form form__register">
    @csrf

    <h5>Borász regisztráció</h5>

    @include('partials.forms.controls.input', [
        'name' => 'winery_name',
        'type' => 'text',
        'label' => '',
        'placeholder' => 'Pincészet neve',
        'attributes' => '',
        'extra_classes' => $errors->has('winery_name') ? 'has-error' : '',
        'helper' => $errors->first('winery_name'),
        'value' => old('winery_name'),
    ])

    @include('partials.forms.controls.input', [
        'name' => 'email',
        'type' => 'email',
        'label' => '',
        'placeholder' => 'E-mail cím',
        'helper' => $errors->first('email'),
        'extra_classes' => $errors->has('email') ? 'has-error' : '',
        'attributes' => '',
        'value' => old('email', ''),
    ])

    @include('partials.forms.controls.password', [
        'name' => 'password',
        'type' => 'password',
        'label' => '',
        'extra_classes' => $errors->has('password') ? 'has-error' : '',
        'placeholder' => 'Jelszó',
        'helper' => $errors->first('password'),
        'attributes' => 'class=js-password-input',
    ])

    @include('partials.forms.password-requirements')

    @include('partials.forms.controls.input', [
        'name' => 'gdpr',
        'type' => 'checkbox',
        'label' =>
            'Nyilatkozom, hogy az <a href="#">Adatvédelmi tájékoztatót </a> és hozzájárulok ahhoz, hogy a Bor.hu felvegye velem a kapcsolatot.',
        'extra_classes' => $errors->has('gdpr')
            ? ' has-error input__group--checkbox'
            : 'input__group--checkbox',
        'value' => '1',
        'checked' => null,
        'helper' => $errors->first('gdpr'),
    ])

    @include('partials.forms.controls.submit', [
        'title' => 'Regisztrálok',
    ])
</form>

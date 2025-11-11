<form method="POST" action="{{ $action }}" class="form form__register form__register--admin">
    @csrf

    @include('partials.forms.controls.input', [
        'name' => 'winery_name',
        'type' => 'text',
        'label' => 'Pincészet neve',
        'placeholder' => 'Pincészet neve',
        'attributes' => '',
        'extra_classes' => $errors->has('winery_name') ? 'has-error' : '',
        'helper' => $errors->first('winery_name'),
        'value' => old('winery_name'),
    ])

    @include('partials.forms.controls.input', [
        'name' => 'email',
        'type' => 'email',
        'label' => 'E-mail cím',
        'placeholder' => 'E-mail cím',
        'helper' => $errors->first('email'),
        'extra_classes' => $errors->has('email') ? 'has-error' : '',
        'attributes' => '',
        'value' => old('email', ''),
    ])

    @include('partials.forms.controls.password', [
        'name' => 'password',
        'type' => 'password',
        'label' => 'Jelszó',
        'extra_classes' => $errors->has('password') ? 'has-error' : '',
        'placeholder' => 'Jelszó',
        'helper' => $errors->first('password'),
        'attributes' => 'class=js-password-input',
    ])

    @include('partials.forms.password-requirements')

    @include('partials.forms.controls.submit', [
        'title' => 'Borász hozzáadása',
    ])
</form>

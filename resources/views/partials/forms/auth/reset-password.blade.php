<form method="POST" action="{{ route('password.update') }}">
    @csrf

    <h5>Új jelszó beállítása</h5>

    <input type="hidden" name="token" value="{{ $token }}">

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

    @include('partials.forms.controls.password', [
        'name' => 'password_confirmation',
        'type' => 'password',
        'label' => '',
        'placeholder' => 'Jelszó',
    ])

    @include('partials.forms.controls.submit', [
        'title' => 'Jelszó beállítása',
    ])
</form>

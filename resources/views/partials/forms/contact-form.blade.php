<form action="{{ $action }}" class="form__contact" method="POST">
    @csrf

    @include('partials.forms.controls.input', [
        'name' => 'contact_name',
        'label' => 'Kapcsolattartó neve*',
        'placeholder' => '',
        'value' => old('contact_name', $data->contact_name ?? ''),
        'helper' => 'Vendéglátás, csoportok fogadása',
        'error' => $errors->first('contact_name'),
        'extra_classes' => $errors->has('contact_name') ? 'has-error' : '',
    ])

    @include('partials.forms.controls.input', [
        'name' => 'mobile_phone',
        'label' => 'Mobiltelefon',
        'placeholder' => 'Pl.: +36202134343',
        'value' => old('mobile_phone', $data->mobile_phone ?? ''),
    ])

    @include('partials.forms.controls.input', [
        'name' => 'landline_phone',
        'label' => 'Vezetékes telefon',
        'placeholder' => 'Pl.: +361234567',
        'value' => old('landline_phone', $data->landline_phone ?? ''),
    ])

    @include('partials.forms.controls.input', [
        'name' => 'email',
        'label' => 'E-mail cím',
        'value' => old('email', $data->email ?? ''),
    ])

    @include('partials.forms.controls.input', [
        'name' => 'website',
        'label' => 'Weboldal linkje',
        'value' => old('website', $data->website ?? ''),
    ])

    @include('partials.forms.controls.input', [
        'name' => 'facebook',
        'label' => 'Facebook oldal linkje',
        'value' => old('facebook', $data->facebook ?? ''),
    ])

    @include('partials.forms.controls.input', [
        'name' => 'instagram',
        'label' => 'Instagram profil linkje',
        'value' => old('instagram', $data->instagram ?? ''),
    ])

    <span class="divider"></span>

    <p>Az alábbi elérhetőségi adatok csak az MTÜ számára láthatóak.</p>

    @include('partials.forms.controls.input', [
        'name' => 'mtu_contact_name',
        'label' => 'A borászat kapcsolattartója az MTÜ felé *',
        'placeholder' => '',
        'value' => old('mtu_contact_name', $data->mtu_contact_name ?? ''),
        'helper' => 'Marketing',
        'error' => $errors->first('mtu_contact_name'),
        'extra_classes' => $errors->has('mtu_contact_name') ? 'has-error' : '',
    ])

    @include('partials.forms.controls.input', [
        'name' => 'mtu_mobile_phone',
        'label' => 'Mobiltelefon',
        'placeholder' => 'Pl.: +36202134343',
        'value' => old('mtu_mobile_phone', $data->mtu_mobile_phone ?? ''),
    ])

    @include('partials.forms.controls.input', [
        'name' => 'mtu_landline_phone',
        'label' => 'Vezetékes telefon',
        'placeholder' => 'Pl.: +361234567',
        'value' => old('mtu_landline_phone', $data->mtu_landline_phone ?? ''),
    ])

    @include('partials.forms.controls.input', [
        'name' => 'mtu_email',
        'label' => 'E-mail cím',
        'value' => old('mtu_email', $data->mtu_email ?? ''),
    ])

    @include('partials.forms.controls.submit')
</form>

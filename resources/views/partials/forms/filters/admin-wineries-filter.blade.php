<form method="GET" action="{{ route('admin.wineries.index') }}" class="form form__admin-wineries-filter">

    <div class="input__group__wrapper">
        @include('partials.forms.controls.input', [
            'name' => 'winery_name',
            'label' => 'Borászat neve',
            'placeholder' => 'Pl.: borász birtok',
            'attributes' => '',
            'value' => request('winery_name' ?? ''),
        ])

        @include('partials.forms.controls.input', [
            'name' => 'email',
            'label' => 'E-mail cím',
            'placeholder' => 'Pl.: info@boraszat.hu',
            'attributes' => '',
            'value' => request('email' ?? ''),
        ])
    </div>

    <div class="buttons__wrapper">
        @include('partials.forms.controls.submit', [
            'title' => 'Szűrés borászatokra',
        ])

        @if (request()->hasAny(['winery_name', 'email']))
            @include('partials.button', [
                'title' => 'Szűrők törlése',
                'url' => route('admin.wineries.index'),
                'type' => 'secondary',
            ])
        @endif
    </div>
</form>

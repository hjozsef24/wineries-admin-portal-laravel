<form action="{{ $action }}" method="POST" class="form form__finalizing">
    @csrf
    <div class="input__group">
        <h6>Profil publikálása</h6>
        <p>Bármikor visszavonható, az adatok továbbra is módosíthatóak maradnak.</p>
        @include('partials.forms.controls.radio-button-group', [
            'name' => 'is_finalized',
            'value' => old('is_finalized', $isFinalized ?? false),
            'labelTrue' => 'Igen',
            'labelFalse' => 'Nem',
        ])
    </div>

    @include('partials.forms.controls.submit')
</form>

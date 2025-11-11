  <form method="POST" action="{{ route('admin.approve.handle', ['token' => $token]) }}" class="form form__approve">
      @csrf

      <h5>Borászat jóváhagyása</h5>

      @include('partials.forms.controls.input', [
          'attributes' => 'disabled',
          'label' => 'Borászat neve',
          'value' => $user->winery_name,
          'name' => 'winery_name',
      ])

      @include('partials.forms.controls.input', [
          'attributes' => 'disabled',
          'label' => 'E-mail cím',
          'value' => $user->email,
          'name' => 'email',
      ])

      @include('partials.forms.controls.input', [
          'attributes' => 'disabled',
          'label' => 'Regisztráció ideje',
          'value' => $user->created_at,
          'name' => 'created_at',
      ])

      <button type="submit" name="action" value="approve" class="btn btn--primary">Jóváhagyás</button>
      <button type="submit" name="action" value="reject" class="btn btn--secondary">Elutasítás</button>
  </form>

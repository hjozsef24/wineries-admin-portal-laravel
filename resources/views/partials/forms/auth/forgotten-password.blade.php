 <form method="POST" action="{{ route('password.email') }}">
     @csrf

     <h5>Jelszó emlékeztető</h5>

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

     @include('partials.forms.controls.submit', [
         'title' => 'Új jelszó küldése',
     ])
 </form>

   <form action="{{ route('logout') }}" method="POST">
       @csrf
       <button type="submit" class="btn btn--primary">Kijelentkezés</button>
   </form>

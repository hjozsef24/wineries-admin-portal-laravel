<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'winery_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
            ],
            'gdpr' => ['required'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        return User::create([
            'winery_name' => $data['winery_name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'is_finalized' => 0
        ]);
    }

    public function register(Request $request)
    {
        $requestAll = $request->all();

        $this->validator($requestAll)->validate();

        $user = $this->create($requestAll);

        event(new Registered($user));

        return redirect()->route('register.success', ['email' => $user->email]);
    }
    
    public function successRegistration(Request $request)
    {
        $email = $request->query('email');

        if (!$email) {
            return redirect()->route('register');
        }

        $card = [
            'image' => asset('images/icons/success.svg'),
            'title' => 'Regisztráció rögzítve!',
            'excerpt' => 'Kollégáink hamarosan felveszik veled a kapcsolatot az alábbi e-mail címen:',
            'highlighted' => $email,
        ];

        $title = 'Sikeres regisztráció';

        return view('auth.success', [
            'card' => $card,
            'title' => $title
        ]);
    }
}

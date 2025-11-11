<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;

class ForgotPasswordController extends Controller
{
    use SendsPasswordResetEmails;

    protected function sendResetLinkResponse(Request $request)
    {
        return $this->successView($request->input('email'));
    }

    protected function sendResetLinkFailedResponse(Request $request, $response)
    {
        return $this->successView($request->input('email'));
    }

    protected function successView(?string $email)
    {
        if (!$email) {
            return redirect()->route('password.request');
        }

        $card = [
            'image' => asset('images/icons/success.svg'),
            'title' => 'Jelszó emlékeztető kérése sikeres!',
            'excerpt' => 'Elküldtük a megerősítő e-mailt:',
            'highlighted' => $email,
            'button' => [
                'url' => route('login'),
                'title' => 'Vissza a Főoldalra'
            ],
        ];

        $title = 'Sikeres jelszó emlékeztető kérés';

        return view('auth.success', compact('card', 'title'));
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ResetPasswordRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class ResetPasswordController extends Controller
{
    public function showResetForm($token = null)
    {
        return view('auth.passwords.reset', ['token' => $token]);
    }

    public function reset(ResetPasswordRequest $request)
    {
        $request->validated();

        $tokenData = $this->getValidToken($request->token);

        $user = $this->getUserByToken($tokenData);

        $this->resetUserPassword($user, $request->password);

        $this->deleteToken($tokenData->email);

        return $this->successView();
    }

    protected function getValidToken(string $token)
    {
        $records = DB::table('password_reset_tokens')->get();

        $tokenData = $records->first(function ($record) use ($token) {
            return Hash::check($token, $record->token);
        });

        if (!$tokenData) {
            return back()->withErrors(['token' => 'Érvénytelen token'])->throwResponse();
        }

        if (now()->greaterThan(Carbon::parse($tokenData->created_at)->addMinutes(config('auth.passwords.users.expire')))) {
            return back()->withErrors(['token' => 'Ez a jelszó-visszaállító link már nem érvényes. Kérjük igényeljen újat.'])->throwResponse();
        }

        return $tokenData;
    }

    protected function getUserByToken($tokenData)
    {
        return User::where('email', $tokenData->email)->firstOrFail();
    }

    protected function resetUserPassword(User $user, string $password): void
    {
        $user->password = Hash::make($password);
        $user->save();

        event(new PasswordReset($user));
    }

    protected function deleteToken(string $email): void
    {
        DB::table('password_reset_tokens')->where('email', $email)->delete();
    }

    protected function successView()
    {
        $card = [
            'image' => asset('images/icons/success.svg'),
            'title' => 'Új jelszó beállítása sikeres!',
            'excerpt' => 'Mostantól új jelszavad használhatod a belépéshez.',
            'button' => [
                'url' => route('login'),
                'title' => 'Tovább a Belépéshez'
            ],
        ];
        $title = 'Új jelszó beállítása sikeres!';

        return view('auth.success', compact('card', 'title'));
    }
}

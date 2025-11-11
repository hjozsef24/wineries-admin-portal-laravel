<?php

namespace App\Listeners;

use App\Mail\AdminApprovalMail;
use App\Models\ApprovalToken;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class SendAdminApprovalEmail
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(Registered $event): void
    {
        $user = $event->user;

        $token = Str::random(64);
        ApprovalToken::create([
            'user_id' => $user->id,
            'token'   => $token,
        ]);

        Mail::to('admin@example.com')->send(
            new AdminApprovalMail($user, $token)
        );
    }
}

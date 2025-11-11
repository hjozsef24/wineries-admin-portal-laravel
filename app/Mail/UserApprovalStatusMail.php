<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserApprovalStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public User $user, public string $action) {}

    public function build()
    {
        $mapping = [
            'approve' => [
                'subject' => 'Regisztráció jóváhagyva',
                'view' => 'emails.user-approved',
            ],
            'reject' => [
                'subject' => 'Regisztráció elutasítva',
                'view' => 'emails.user-rejected',
            ],
        ];

        $status = $mapping[$this->action];

        return $this->subject($status['subject'])
            ->view($status['view'])
            ->with([
                'winery_name' => $this->user->winery_name,
            ]);
    }
}

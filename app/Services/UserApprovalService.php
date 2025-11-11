<?php

namespace App\Services;

use App\Models\User;
use App\Mail\UserApprovalStatusMail;
use Illuminate\Support\Facades\Mail;

class UserApprovalService
{
    /**
    * Handles approval or rejection.
     *
     * @param User $user
     * @param string $action 'approve' or 'reject'
     */
    public function handle(User $user, string $action): void
    {
        if ($action === 'approve') {
            $this->approveUser($user);
        } elseif ($action === 'reject') {
            $this->rejectUser($user);
        }

        $this->sendEmail($user, $action);
    }

    protected function approveUser(User $user): void
    {
        $user->is_approved = true;
        $user->email_verified_at = now();
        $user->save();
    }

    protected function rejectUser(User $user): void
    {
        $user->delete();
    }

    protected function sendEmail(User $user, string $action): void
    {
        Mail::to($user->email)->send(new UserApprovalStatusMail($user, $action));
    }
}

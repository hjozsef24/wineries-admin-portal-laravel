<?php

namespace App\Services;

use App\Models\User;
use App\Models\Contact;
use Exception;

class ContactService
{
    public function createOrUpdateForUser(int $userId, array $data): Contact
    {
        try {
            $user = User::findOrFail($userId);

            return $user->contact()->updateOrCreate(
                [],
                $data
            );
        } catch (Exception $e) {
            throw new Exception('Az elérhetőségek mentése sikertelen: ' . $e->getMessage());
        }
    }
}

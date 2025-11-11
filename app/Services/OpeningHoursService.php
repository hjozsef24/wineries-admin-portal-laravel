<?php

namespace App\Services;

use App\Models\OpeningHours;
use App\Models\User;
use Exception;

class OpeningHoursService
{
    public function createOrUpdateForUser(int $userId, array $data): OpeningHours
    {
        try {
            $user = User::findOrFail($userId);

            return $user->openingHours()->updateOrCreate(
                [],
                $data
            );
        } catch (Exception $e) {
            throw new Exception('A nyitvatartás mentése sikertelen: ' . $e->getMessage());
        }
    }
}

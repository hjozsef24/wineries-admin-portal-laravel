<?php

namespace App\Services;

use App\Models\Location;
use App\Models\User;
use Exception;

class LocationService
{
    public function createOrUpdateForUser(int $userId, array $data): Location
    {
        try {
            $user = User::findOrFail($userId);

            return $user->location()->updateOrCreate(
                [],
                $data
            );
        } catch (Exception $e) {
            throw new Exception('Az elhelyezkedés mentése sikertelen: ' . $e->getMessage());
        }
    }
}

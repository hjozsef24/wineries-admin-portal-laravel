<?php

namespace App\Services;

use App\Models\BasicData;
use App\Models\User;
use Exception;

class BasicDataService
{
    public function createOrUpdateForUser(int $userId, array $data): BasicData
    {
        try {
            $user = User::findOrFail($userId);

            return $user->basicData()->updateOrCreate(
                [],
                $data
            );
        } catch (Exception $e) {
            throw new Exception('Az alapadatok mentése sikertelen: ' . $e->getMessage());
        }
    }
}

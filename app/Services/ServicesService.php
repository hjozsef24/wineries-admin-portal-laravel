<?php

namespace App\Services;

use App\Models\Services;
use App\Models\User;
use Exception;

class ServicesService
{
    public function createOrUpdateForUser(int $userId, array $data): Services
    {
        try {
            $user = User::findOrFail($userId);

            return $user->services()->updateOrCreate(
                [],
                $data
            );
        } catch (Exception $e) {
            throw new Exception('A szolgáltatások mentése sikertelen: ' . $e->getMessage());
        }
    }
}

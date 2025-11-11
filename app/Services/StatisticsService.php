<?php

namespace App\Services;

use App\Models\Statistics;
use App\Models\User;
use Exception;

class StatisticsService
{
    public function createOrUpdateForUser(int $userId, array $data): Statistics
    {
        try {
            $user = User::findOrFail($userId);

            return $user->statistics()->updateOrCreate(
                [],
                $data
            );
        } catch (Exception $e) {
            throw new Exception('A statisztikák mentése sikertelen: ' . $e->getMessage());
        }
    }
}

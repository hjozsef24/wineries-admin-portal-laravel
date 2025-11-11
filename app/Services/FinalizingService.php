<?php

namespace App\Services;

use App\Models\User;
use Exception;

class FinalizingService
{
    public function checkFinalizationStatus(User $user, array $relations): array
    {
        return collect($relations)
            ->mapWithKeys(function ($relation) use ($user) {
                if (!method_exists($user, $relation)) {
                    return [$relation => false];
                }

                $relationInstance = $user->$relation();
                $exists = $relationInstance->exists();

                return [$relation => $exists];
            })
            ->toArray();
    }
    public function updateUserFinalizationStatus(int $userId, string $isFinalized): User
    {
        try {
            $user = User::findOrFail($userId);
            $user->update(['is_finalized' => $isFinalized]);
            return $user;
        } catch (Exception $e) {
            throw new Exception('A profil módosítása sikertelen: ' . $e->getMessage());
        }
    }
}

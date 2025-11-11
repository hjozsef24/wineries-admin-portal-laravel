<?php

namespace App\Services\Admin;

use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Hash;

class WineryService
{
    protected array $sortable = ['winery_name'];

    public function getWineriesPaginated(array $filters = [], ?string $sort = 'winery_name', ?string $direction = 'asc', int $perPage = 10)
    {
        $query = User::where('role', 'winery');

        foreach ($filters as $key => $value) {
            if ($value) {
                $query->where($key, 'like', "%$value%");
            }
        }

        if (in_array($sort, $this->sortable)) {
            $query->orderBy($sort, $direction);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function deleteUser(User $user): bool
    {
        try {
            $user->delete();
            return true;
        } catch (Exception $e) {
            throw new Exception('A borászat törlése sikertelen: ' . $e->getMessage());
        }
    }

    public function createWineryUser(array $data): User
    {
        return User::create([
            'winery_name'  => $data['winery_name'],
            'email'        => $data['email'],
            'password'     => Hash::make($data['password']),
            'is_approved'  => 1,
            'is_finalized' => 0,
            'gdpr'         => 1,
        ]);
    }
}

<?php

namespace App\Services\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminService
{
    public function createSuperAdmin(array $data): User
    {
        return User::create([
            'winery_name'     => $data['winery_name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => 'superadmin',
            'is_approved' => 1
        ]);
    }
}

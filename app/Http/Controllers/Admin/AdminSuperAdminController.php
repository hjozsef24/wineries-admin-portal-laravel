<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSuperAdminRequest;
use App\Models\User;
use App\Services\Admin\SuperAdminService;
use Illuminate\Support\Facades\Auth;

class AdminSuperAdminController extends Controller
{
    protected SuperAdminService $adminUserService;

    public function __construct(SuperAdminService $adminUserService)
    {
        $this->adminUserService = $adminUserService;
    }

    public function index()
    {
        $currentUserId = Auth::id();
        $adminUsers = User::where('role', 'superadmin')->get();
        return view("admin.superadmins", compact('adminUsers', 'currentUserId'));
    }

    public function store(StoreSuperAdminRequest $request)
    {
        $data = $request->validated();

        $this->adminUserService->createSuperAdmin($data);

        return redirect()->route('admin.superadmins.index')
            ->with('success', 'Új admin sikeresen létrehozva.');
    }

    public function destroy(User $user)
    {
        if ($user->role !== 'superadmin') {
            abort(403, 'Csak superadmin törölhető.');
        }

        $user->delete();

        return redirect()->route('admin.superadmins.index')
            ->with('success', 'Admin törölve.');
    }
}

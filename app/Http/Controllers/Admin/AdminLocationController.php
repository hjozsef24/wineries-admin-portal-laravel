<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLocationRequest;
use App\Services\LocationService;

class AdminLocationController extends Controller
{
    public function __construct(protected LocationService $locationService) {}

    public function update(StoreLocationRequest $request, $user)
    {
        $data = $request->validated();

        $this->locationService->createOrUpdateForUser($user, $data);

        return redirect()
            ->route('admin.wineries.edit', $user)
            ->with('success', 'Elhelyezkedés sikeresen frissítve');
    }
}

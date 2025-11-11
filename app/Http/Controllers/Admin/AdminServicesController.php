<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServicesRequest;
use App\Services\ServicesService;

class AdminServicesController extends Controller
{
    public function __construct(protected ServicesService $servicesService) {}

    public function update(StoreServicesRequest $request, $user)
    {
        $data = $request->validated();

        $this->servicesService->createOrUpdateForUser($user, $data);

        return redirect()
            ->route('admin.wineries.edit', $user)
            ->with('success', 'Szolgáltatások sikeresen frissítve');
    }
}

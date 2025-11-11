<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFinalizingRequest;
use App\Services\FinalizingService;

class AdminFinalizingController extends Controller
{
    public function __construct(protected FinalizingService $finalizingService) {}

    public function update(StoreFinalizingRequest $request, $user)
    {
        $data = $request->validated();

        $this->finalizingService->updateUserFinalizationStatus($user, $data['is_finalized']);

        return redirect()
            ->route('admin.wineries.edit', $user)
            ->with('success', 'Sikeres profil módosítás');
    }
}

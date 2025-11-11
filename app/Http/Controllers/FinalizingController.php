<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFinalizingRequest;
use App\Services\FinalizingService;
use Illuminate\Support\Facades\Auth;

class FinalizingController
{
    public function index(FinalizingService $finalizingService)
    {
        $user = Auth::user();

        $statuses = $finalizingService->checkFinalizationStatus($user, [
            'basicData',
            'contact',
            'location',
            'openingHours',
            'services',
            'statistics',
        ]);

        return view('finalizing.index', [
            'statuses' => $statuses,
            'isFinalized' => $user->is_finalized,
        ]);
    }

    public function store(StoreFinalizingRequest $request, FinalizingService $finalizingService)
    {
        $userId = Auth::id();
        $data = $request->validated();

        try {
            $finalizingService->updateUserFinalizationStatus($userId, $data['is_finalized']);

            return redirect()
                ->route('profile.finalizing.index')
                ->with('success', 'Sikeres profil módosítás');
        } catch (\Exception $e) {
            return redirect()
                ->route('profile.finalizing.index')
                ->with('error', $e->getMessage());
        }
    }
}

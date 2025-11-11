<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStatisticsRequest;
use App\Services\StatisticsService;

class AdminStatisticsController extends Controller
{
    public function __construct(protected StatisticsService $statisticsService) {}

    public function update(StoreStatisticsRequest $request, $user)
    {
        $data = $request->validated();

        $this->statisticsService->createOrUpdateForUser($user, $data);

        return redirect()
            ->route('admin.wineries.edit', $user)
            ->with('success', 'Statisztikák sikeresen frissítve');
    }
}

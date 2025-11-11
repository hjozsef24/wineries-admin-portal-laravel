<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStatisticsRequest;
use App\Services\StatisticsService;
use Illuminate\Support\Facades\Auth;
use Exception;

class StatisticsController extends Controller
{
    public function index(StatisticsService $statisticsService)
    {
        $user = Auth::user();
        $data = $user->statistics;

        return view('statistics.index', compact('data'));
    }

    public function store(StoreStatisticsRequest $request, StatisticsService $statisticsService)
    {
        $data = $request->validated();
        $userId = Auth::id();

        try {
            $statisticsService->createOrUpdateForUser($userId, $data);

            return redirect()
                ->route('profile.statistics.index')
                ->with('success', 'Statisztikák sikeresen mentve!');
        } catch (Exception $e) {
            return redirect()
                ->route('profile.statistics.index')
                ->with('error', $e->getMessage());
        }
    }
}

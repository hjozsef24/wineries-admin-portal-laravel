<?php

namespace App\Http\Controllers;

use App\Services\OpeningHoursService;
use App\Http\Requests\StoreOpeningHoursRequest;
use Illuminate\Support\Facades\Auth;
use Exception;

class OpeningHoursController extends Controller
{
    public function index(OpeningHoursService $openingHoursService)
    {
        $user = Auth::user();
        $data = $user->openingHours;

        return view('openingHours.index', compact('data'));
    }

    public function store(StoreOpeningHoursRequest $request, OpeningHoursService $openingHoursService)
    {
        $data = $request->validated();
        $userId = Auth::id();

        try {
            $openingHoursService->createOrUpdateForUser($userId, $data);

            return redirect()
                ->route('profile.openingHours.index')
                ->with('success', 'Nyitvatartás sikeresen mentve!');
        } catch (Exception $e) {
            return redirect()
                ->route('profile.openingHours.index')
                ->with('error', $e->getMessage());
        }
    }
}

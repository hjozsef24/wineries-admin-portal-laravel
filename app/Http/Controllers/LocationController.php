<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLocationRequest;
use App\Services\Api\LocationApiService;
use App\Services\LocationService;
use Illuminate\Support\Facades\Auth;
use Exception;

class LocationController extends Controller
{
    protected LocationApiService $wpService;

    public function __construct(LocationApiService $wpService)
    {
        $this->wpService = $wpService;
    }

    public function index(LocationService $locationService)
    {
        $wineCountries = $this->wpService->getWineCountries();

        $formattedWineCountries = array_map(fn($item) => [
            'value' => $item['id'],
            'name'  => $item['title']
        ], $wineCountries);

        $user = Auth::user();
        $location = $user->location;

        return view('location.index', [
            'wineCountries' => $formattedWineCountries,
            'location'      => $location
        ]);
    }


    public function store(StoreLocationRequest $request, LocationService $locationService)
    {
        $data = $request->validated();
        $userId = Auth::id();

        try {
            $locationService->createOrUpdateForUser($userId, $data);

            return redirect()
                ->route('profile.location.index')
                ->with('success', 'Elhelyezkedés sikeresen mentve!');
        } catch (Exception $e) {
            return redirect()
                ->route('profile.location.index')
                ->with('error', $e->getMessage());
        }
    }
}

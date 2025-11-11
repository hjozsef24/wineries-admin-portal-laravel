<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServicesRequest;
use App\Services\ServicesService;
use Illuminate\Support\Facades\Auth;
use Exception;

class ServicesController extends Controller
{
    public function index(ServicesService $servicesService)
    {
        $user = Auth::user();
        $data = $user->services;

        return view('services.index', compact('data'));
    }

    public function store(StoreServicesRequest $request, ServicesService $servicesService)
    {
        $data = $request->validated();
        $userId = Auth::id();

        try {

            $servicesService->createOrUpdateForUser($userId, $data);

            return redirect()
                ->route('profile.services.index')
                ->with('success', 'Szolgáltatások sikeresen mentve!');
        } catch (Exception $e) {
            return redirect()
                ->route('profile.services.index')
                ->with('error', $e->getMessage());
        }
    }
}

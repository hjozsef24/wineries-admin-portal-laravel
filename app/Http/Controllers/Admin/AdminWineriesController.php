<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAdminUserRegistrationRequest;
use App\Models\User;
use App\Services\Admin\WineryService;
use App\Services\Api\LocationApiService;
use App\Services\Api\WinesApiService;
use Illuminate\Http\Request;

use Exception;

class AdminWineriesController extends Controller
{
    protected LocationApiService $wpService;
    protected WinesApiService $winesApiService;

    public function __construct(LocationApiService $wpService, WinesApiService $winesApiService)
    {
        $this->wpService = $wpService;
        $this->winesApiService = $winesApiService;
    }

    public function index(Request $request, WineryService $service)
    {
        $filters = $request->only(['winery_name', 'email']);
        $sort = $request->get('sort', 'winery_name');
        $direction = $request->get('direction', 'asc');

        $wineries = $service->getWineriesPaginated($filters, $sort, $direction, 10);

        return view('admin.wineries.index', compact('wineries', 'sort', 'direction'));
    }

    public function edit(User $user)
    {
        $wineCountries = $this->wpService->getWineCountries();

        $formattedWineCountries = array_map(fn($item) => [
            'value' => $item['id'],
            'name'  => $item['title']
        ], $wineCountries);

        $wines = $this->winesApiService->getWines();

        return view('admin.wineries.edit', [
            'user' => $user,
            'wineCountries' => $formattedWineCountries,
            'wines' => $wines
        ]);
    }

    public function create()
    {
        return view('admin.wineries.create');
    }

    public function store(StoreAdminUserRegistrationRequest $request, WineryService $service)
    {
        $data = $request->validated();

        $user = $service->createWineryUser($data);

        return redirect()
            ->route('admin.wineries.edit', $user->id)
            ->with('success', 'Borászat sikeresen létrehozva');
    }

    public function destroy(User $user, WineryService $service)
    {
        try {
            $service->deleteUser($user);

            return response()->json([
                'success' => true,
                'message' => 'Borászat sikeresen törölve.'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 422);
        }
    }
}

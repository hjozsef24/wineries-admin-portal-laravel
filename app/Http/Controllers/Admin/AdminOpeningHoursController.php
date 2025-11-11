<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOpeningHoursRequest;
use App\Services\OpeningHoursService;

class AdminOpeningHoursController extends Controller
{
    public function __construct(protected OpeningHoursService $openingHoursService) {}

    public function update(StoreOpeningHoursRequest $request, $user)
    {
        $data = $request->validated();

        $this->openingHoursService->createOrUpdateForUser($user, $data);

        return redirect()
            ->route('admin.wineries.edit', $user)
            ->with('success', 'Nyitvatartás sikeresen frissítve');
    }
}

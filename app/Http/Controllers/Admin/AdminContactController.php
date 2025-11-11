<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use App\Services\ContactService;

class AdminContactController extends Controller
{
    public function __construct(protected ContactService $contactService) {}

    public function update(StoreContactRequest $request, $user)
    {
        $data = $request->validated();

        $this->contactService->createOrUpdateForUser($user, $data);

        return redirect()
            ->route('admin.wineries.edit', $user)
            ->with('success', 'Kapcsolat sikeresen frissítve');
    }
}

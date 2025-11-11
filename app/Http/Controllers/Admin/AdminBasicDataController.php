<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBasicDataRequest;
use App\Models\User;
use App\Services\BasicDataService;
use App\Services\FileHandlerService;

class AdminBasicDataController extends Controller
{
    public function __construct(
        protected BasicDataService $basicDataService,
        protected FileHandlerService $fileHandlerService
    ) {}

    public function update(StoreBasicDataRequest $request, User $user)
    {
        $data = $request->validated();

        $fileFields = ['cultivation_certificate', 'logo', 'thumbnail'];
        $existingData = $user->basicData;

        foreach ($fileFields as $fileField) {
            $existingFile = $existingData[$fileField] ?? null;

            $data[$fileField] = $this->fileHandlerService->handleFileField(
                $request->file($fileField),
                $request->input($fileField . '_remove'),
                $existingFile
            );
        }

        $data['gallery'] = $this->fileHandlerService->handleGallery(
            $request->input('gallery_existing', []),
            $request->input('gallery_remove', []),
            $request->file('gallery') ?? []
        );

        $this->basicDataService->createOrUpdateForUser($user->id, $data);

        return redirect()
            ->route('admin.wineries.edit', $user)
            ->with('success', 'Alapadatok sikeresen frissítve');
    }
}

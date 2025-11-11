<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBasicDataRequest;
use App\Services\Api\WinesApiService;
use App\Services\BasicDataService;
use App\Services\FileHandlerService;
use Illuminate\Support\Facades\Auth;
use Exception;

class BasicDataController
{
    protected BasicDataService $basicDataService;
    protected FileHandlerService $fileHandlerService;
    protected WinesApiService $winesApiService;

    public function __construct(
        BasicDataService $basicDataService,
        FileHandlerService $fileHandlerService,
        WinesApiService $winesApiService
    ) {
        $this->basicDataService = $basicDataService;
        $this->fileHandlerService = $fileHandlerService;
        $this->winesApiService = $winesApiService;
    }

    public function index()
    {
        $user = Auth::user();
        $data = $user->basicData;
        $wines = $this->winesApiService->getWines();

        return view('basicData.index', compact('data', 'wines'));
    }

    public function store(StoreBasicDataRequest $request)
    {
        $user = Auth::user();
        $userId = $user->id;
        $data = $request->validated();
        $existingData = $user->basicData;

        try {
            $fileFields = ['cultivation_certificate', 'logo', 'thumbnail'];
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

            $this->basicDataService->createOrUpdateForUser($userId, $data);

            return redirect()
                ->route('profile.basicData.index')
                ->with('success', 'Alapadatok sikeresen mentve!');
        } catch (Exception $e) {
            return redirect()
                ->route('profile.basicData.index')
                ->with('error', $e->getMessage());
        }
    }
}

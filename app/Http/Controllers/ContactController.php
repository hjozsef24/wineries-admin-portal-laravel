<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Services\ContactService;
use Illuminate\Support\Facades\Auth;
use Exception;

class ContactController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $data = $user->contact;

        return view('contact.index', compact('data'));
    }

    public function store(StoreContactRequest $request, ContactService $contactService)
    {
        $data = $request->validated();
        $userId = Auth::id();

        try {
            $contactService->createOrUpdateForUser($userId, $data);

            return redirect()
                ->route('profile.contact.index')
                ->with('success', 'Elérhetőségek sikeresen mentve!');
        } catch (Exception $e) {
            return redirect()
                ->route('profile.contact.index')
                ->with('error', $e->getMessage());
        }
    }
}

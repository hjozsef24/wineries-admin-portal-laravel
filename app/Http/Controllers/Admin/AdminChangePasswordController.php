<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\ChangePasswordRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminChangePasswordController extends Controller
{
    public function update(ChangePasswordRequest $request)
    {
        $data = $request->validated();

        $user = Auth::user();

        $user->password = Hash::make($data['password']);
        $user->save();

        return redirect()->route('admin.settings')->with('success', 'A jelszó sikeresen megváltozott.');
    }
}

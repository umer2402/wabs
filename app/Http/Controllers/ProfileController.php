<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('profile.edit', [
            'user' => $this->user(),
        ]);
    }

    public function update(ProfileRequest $request): RedirectResponse
    {
        $data = Arr::except($request->validated(), ['password_confirmation']);

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $this->user()?->update($data);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Profile updated successfully.');
    }
}

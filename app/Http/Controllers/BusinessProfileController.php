<?php

namespace App\Http\Controllers;

use App\Http\Requests\BusinessRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BusinessProfileController extends Controller
{
    public function edit(): View
    {
        return view('business-profile.edit', [
            'business' => $this->business(),
        ]);
    }

    public function update(BusinessRequest $request): RedirectResponse
    {
        $business = $this->business();
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            if ($business->logo) {
                Storage::disk('public')->delete($business->logo);
            }

            $data['logo'] = $request->file('logo')->store('businesses', 'public');
        }

        $business->update($data);

        return redirect()
            ->route('business-profile.edit')
            ->with('success', 'Business profile updated successfully.');
    }
}

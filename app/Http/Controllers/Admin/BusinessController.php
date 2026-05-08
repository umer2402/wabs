<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminBusinessRequest;
use App\Models\Business;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BusinessController extends Controller
{
    public function index(): View
    {
        abort_unless($this->isSuperAdmin(), 403);

        return view('admin.businesses.index', [
            'businesses' => Business::with('currentSubscription.plan')->latest()->paginate(12),
            'business' => new Business([
                'currency' => config('womt.currency'),
                'timezone' => config('womt.default_timezone'),
                'status' => 'active',
            ]),
        ]);
    }

    public function store(AdminBusinessRequest $request): RedirectResponse
    {
        abort_unless($this->isSuperAdmin(), 403);
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('businesses', 'public');
        }

        $business = Business::create($data);

        if ($business->email && ! User::where('email', $business->email)->exists()) {
            User::create([
                'business_id' => $business->id,
                'name' => $business->owner_name,
                'email' => $business->email,
                'phone' => $business->phone,
                'role' => 'business_admin',
                'status' => 'active',
                'password' => 'password',
            ]);
        }

        return redirect()
            ->route('admin.businesses.index')
            ->with('success', 'Business created successfully. Default business admin password is password when a new admin user is auto-created.');
    }

    public function edit(Business $business): View
    {
        abort_unless($this->isSuperAdmin(), 403);

        return view('admin.businesses.index', [
            'businesses' => Business::with('currentSubscription.plan')->latest()->paginate(12),
            'business' => $business,
        ]);
    }

    public function update(AdminBusinessRequest $request, Business $business): RedirectResponse
    {
        abort_unless($this->isSuperAdmin(), 403);
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            if ($business->logo) {
                Storage::disk('public')->delete($business->logo);
            }

            $data['logo'] = $request->file('logo')->store('businesses', 'public');
        }

        $business->update($data);

        return redirect()
            ->route('admin.businesses.index')
            ->with('success', 'Business updated successfully.');
    }

    public function destroy(Business $business): RedirectResponse
    {
        abort_unless($this->isSuperAdmin(), 403);
        $business->delete();

        return redirect()
            ->route('admin.businesses.index')
            ->with('success', 'Business deleted successfully.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\StaffRequest;
use App\Models\User;
use App\Services\SubscriptionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function __construct(
        private readonly SubscriptionService $subscriptionService,
    ) {
    }

    public function index(): View
    {
        return view('staff.index', [
            'staffMembers' => User::query()
                ->where('business_id', $this->business()->id)
                ->where('role', '!=', 'super_admin')
                ->latest()
                ->paginate(12),
            'staff' => new User([
                'status' => 'active',
                'role' => 'sales_staff',
            ]),
            'remainingUserLimit' => $this->subscriptionService->remaining($this->business(), 'users'),
        ]);
    }

    public function store(StaffRequest $request): RedirectResponse
    {
        $this->subscriptionService->enforce($this->business(), 'users');

        User::create([
            ...Arr::except($request->validated(), 'password_confirmation'),
            'business_id' => $this->business()->id,
        ]);

        return redirect()
            ->route('staff.index')
            ->with('success', 'Staff member created successfully.');
    }

    public function edit(User $staff): View
    {
        $this->ensureBusinessOwnership($staff);

        return view('staff.index', [
            'staffMembers' => User::query()
                ->where('business_id', $this->business()->id)
                ->where('role', '!=', 'super_admin')
                ->latest()
                ->paginate(12),
            'staff' => $staff,
            'remainingUserLimit' => $this->subscriptionService->remaining($this->business(), 'users'),
        ]);
    }

    public function update(StaffRequest $request, User $staff): RedirectResponse
    {
        $this->ensureBusinessOwnership($staff);
        $data = Arr::except($request->validated(), ['password_confirmation']);

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $staff->update($data);

        return redirect()
            ->route('staff.index')
            ->with('success', 'Staff member updated successfully.');
    }

    public function destroy(User $staff): RedirectResponse
    {
        $this->ensureBusinessOwnership($staff);

        abort_if($staff->id === $this->user()?->id, 422, 'You cannot delete your own account.');

        $staff->delete();

        return redirect()
            ->route('staff.index')
            ->with('success', 'Staff member deleted successfully.');
    }
}

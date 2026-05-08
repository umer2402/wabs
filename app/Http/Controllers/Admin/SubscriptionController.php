<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubscriptionRequest;
use App\Models\Business;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function index(): View
    {
        abort_unless($this->isSuperAdmin(), 403);

        return view('admin.subscriptions.index', [
            'subscriptions' => Subscription::with(['business', 'plan'])->latest()->paginate(12),
            'subscription' => new Subscription([
                'billing_cycle' => 'monthly',
                'status' => 'active',
                'start_date' => now()->toDateString(),
                'end_date' => now()->addMonth()->toDateString(),
            ]),
            'businesses' => Business::orderBy('business_name')->get(),
            'plans' => Plan::where('status', 'active')->orderBy('plan_name')->get(),
        ]);
    }

    public function store(SubscriptionRequest $request): RedirectResponse
    {
        abort_unless($this->isSuperAdmin(), 403);

        Subscription::create([
            ...$request->validated(),
            'activated_by' => $this->user()?->id,
        ]);

        return redirect()
            ->route('admin.subscriptions.index')
            ->with('success', 'Subscription created successfully.');
    }

    public function edit(Subscription $subscription): View
    {
        abort_unless($this->isSuperAdmin(), 403);

        return view('admin.subscriptions.index', [
            'subscriptions' => Subscription::with(['business', 'plan'])->latest()->paginate(12),
            'subscription' => $subscription,
            'businesses' => Business::orderBy('business_name')->get(),
            'plans' => Plan::where('status', 'active')->orderBy('plan_name')->get(),
        ]);
    }

    public function update(SubscriptionRequest $request, Subscription $subscription): RedirectResponse
    {
        abort_unless($this->isSuperAdmin(), 403);
        $subscription->update([
            ...$request->validated(),
            'activated_by' => $this->user()?->id,
        ]);

        return redirect()
            ->route('admin.subscriptions.index')
            ->with('success', 'Subscription updated successfully.');
    }

    public function destroy(Subscription $subscription): RedirectResponse
    {
        abort_unless($this->isSuperAdmin(), 403);
        $subscription->delete();

        return redirect()
            ->route('admin.subscriptions.index')
            ->with('success', 'Subscription deleted successfully.');
    }
}

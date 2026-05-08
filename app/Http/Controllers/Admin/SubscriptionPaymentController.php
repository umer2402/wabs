<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubscriptionPaymentRequest;
use App\Models\Business;
use App\Models\Plan;
use App\Models\SubscriptionPayment;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SubscriptionPaymentController extends Controller
{
    public function index(): View
    {
        abort_unless($this->isSuperAdmin(), 403);

        return view('admin.subscription-payments.index', [
            'payments' => SubscriptionPayment::with(['business', 'plan', 'approver'])->latest()->paginate(12),
            'payment' => new SubscriptionPayment([
                'status' => 'pending',
            ]),
            'businesses' => Business::orderBy('business_name')->get(),
            'plans' => Plan::orderBy('plan_name')->get(),
        ]);
    }

    public function store(SubscriptionPaymentRequest $request): RedirectResponse
    {
        abort_unless($this->isSuperAdmin(), 403);
        $data = $request->validated();

        if ($request->hasFile('screenshot')) {
            $data['screenshot'] = $request->file('screenshot')->store('subscription-payments', 'public');
        }

        if ($data['status'] === 'approved') {
            $data['approved_by'] = $this->user()?->id;
            $data['approved_at'] = now();
        }

        SubscriptionPayment::create($data);

        return redirect()
            ->route('admin.subscription-payments.index')
            ->with('success', 'Subscription payment recorded successfully.');
    }

    public function update(SubscriptionPaymentRequest $request, SubscriptionPayment $subscriptionPayment): RedirectResponse
    {
        abort_unless($this->isSuperAdmin(), 403);
        $data = $request->validated();

        if ($request->hasFile('screenshot')) {
            $data['screenshot'] = $request->file('screenshot')->store('subscription-payments', 'public');
        }

        if ($data['status'] === 'approved') {
            $data['approved_by'] = $this->user()?->id;
            $data['approved_at'] = now();
        }

        $subscriptionPayment->update($data);

        return redirect()
            ->route('admin.subscription-payments.index')
            ->with('success', 'Subscription payment updated successfully.');
    }
}

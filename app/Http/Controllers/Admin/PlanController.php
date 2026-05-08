<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PlanRequest;
use App\Models\Plan;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PlanController extends Controller
{
    public function index(): View
    {
        abort_unless($this->isSuperAdmin(), 403);

        return view('admin.plans.index', [
            'plans' => Plan::latest()->paginate(12),
            'plan' => new Plan([
                'status' => 'active',
            ]),
        ]);
    }

    public function store(PlanRequest $request): RedirectResponse
    {
        abort_unless($this->isSuperAdmin(), 403);
        Plan::create($request->validated());

        return redirect()
            ->route('admin.plans.index')
            ->with('success', 'Plan created successfully.');
    }

    public function edit(Plan $plan): View
    {
        abort_unless($this->isSuperAdmin(), 403);

        return view('admin.plans.index', [
            'plans' => Plan::latest()->paginate(12),
            'plan' => $plan,
        ]);
    }

    public function update(PlanRequest $request, Plan $plan): RedirectResponse
    {
        abort_unless($this->isSuperAdmin(), 403);
        $plan->update($request->validated());

        return redirect()
            ->route('admin.plans.index')
            ->with('success', 'Plan updated successfully.');
    }

    public function destroy(Plan $plan): RedirectResponse
    {
        abort_unless($this->isSuperAdmin(), 403);
        $plan->delete();

        return redirect()
            ->route('admin.plans.index')
            ->with('success', 'Plan deleted successfully.');
    }
}

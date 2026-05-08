<?php

namespace App\Http\Controllers;

use App\Http\Requests\AutomationRuleRequest;
use App\Models\AutomationRule;
use App\Models\WhatsAppTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AutomationRuleController extends Controller
{
    public function index(): View
    {
        return view('automation-rules.index', [
            'rules' => AutomationRule::forBusiness($this->business()->id)->with('template')->latest()->paginate(12),
            'rule' => new AutomationRule([
                'send_via' => 'click_to_send',
                'is_enabled' => true,
            ]),
            'templates' => WhatsAppTemplate::forBusiness($this->business()->id)->orderBy('template_name')->get(),
        ]);
    }

    public function store(AutomationRuleRequest $request): RedirectResponse
    {
        AutomationRule::create([
            ...$request->validated(),
            'business_id' => $this->business()->id,
            'is_enabled' => (bool) ($request->validated()['is_enabled'] ?? false),
        ]);

        return redirect()
            ->route('automation-rules.index')
            ->with('success', 'Automation rule saved successfully.');
    }

    public function edit(AutomationRule $automationRule): View
    {
        $this->ensureBusinessOwnership($automationRule);

        return view('automation-rules.index', [
            'rules' => AutomationRule::forBusiness($this->business()->id)->with('template')->latest()->paginate(12),
            'rule' => $automationRule,
            'templates' => WhatsAppTemplate::forBusiness($this->business()->id)->orderBy('template_name')->get(),
        ]);
    }

    public function update(AutomationRuleRequest $request, AutomationRule $automationRule): RedirectResponse
    {
        $this->ensureBusinessOwnership($automationRule);
        $automationRule->update([
            ...$request->validated(),
            'is_enabled' => (bool) ($request->validated()['is_enabled'] ?? false),
        ]);

        return redirect()
            ->route('automation-rules.index')
            ->with('success', 'Automation rule updated successfully.');
    }

    public function destroy(AutomationRule $automationRule): RedirectResponse
    {
        $this->ensureBusinessOwnership($automationRule);
        $automationRule->delete();

        return redirect()
            ->route('automation-rules.index')
            ->with('success', 'Automation rule deleted successfully.');
    }
}

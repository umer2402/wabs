<?php

namespace App\Http\Controllers;

use App\Http\Requests\WhatsAppTemplateRequest;
use App\Models\WhatsAppTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WhatsAppTemplateController extends Controller
{
    public function index(Request $request): View
    {
        $query = WhatsAppTemplate::forBusiness($this->business()->id)->latest();

        if ($request->filled('template_type')) {
            $query->where('template_type', $request->string('template_type'));
        }

        return view('whatsapp-templates.index', [
            'templates' => $query->paginate(12)->withQueryString(),
            'filters' => $request->only('template_type'),
        ]);
    }

    public function create(): View
    {
        return view('whatsapp-templates.form', [
            'template' => new WhatsAppTemplate([
                'language' => 'en',
                'status' => 'active',
            ]),
        ]);
    }

    public function store(WhatsAppTemplateRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['business_id'] = $this->business()->id;
        $data['language'] = $data['language'] ?? 'en';
        $data['is_default'] = (bool) ($data['is_default'] ?? false);

        if ($data['is_default']) {
            WhatsAppTemplate::forBusiness($this->business()->id)
                ->where('template_type', $data['template_type'])
                ->update(['is_default' => false]);
        }

        WhatsAppTemplate::create($data);

        return redirect()
            ->route('whatsapp-templates.index')
            ->with('success', 'WhatsApp template created successfully.');
    }

    public function edit(WhatsAppTemplate $whatsappTemplate): View
    {
        $this->ensureBusinessOwnership($whatsappTemplate);

        return view('whatsapp-templates.form', [
            'template' => $whatsappTemplate,
        ]);
    }

    public function update(WhatsAppTemplateRequest $request, WhatsAppTemplate $whatsappTemplate): RedirectResponse
    {
        $this->ensureBusinessOwnership($whatsappTemplate);
        $data = $request->validated();
        $data['is_default'] = (bool) ($data['is_default'] ?? false);

        if ($data['is_default']) {
            WhatsAppTemplate::forBusiness($this->business()->id)
                ->where('template_type', $data['template_type'])
                ->whereKeyNot($whatsappTemplate->id)
                ->update(['is_default' => false]);
        }

        $whatsappTemplate->update($data);

        return redirect()
            ->route('whatsapp-templates.index')
            ->with('success', 'WhatsApp template updated successfully.');
    }

    public function destroy(WhatsAppTemplate $whatsappTemplate): RedirectResponse
    {
        $this->ensureBusinessOwnership($whatsappTemplate);
        $whatsappTemplate->delete();

        return redirect()
            ->route('whatsapp-templates.index')
            ->with('success', 'WhatsApp template deleted successfully.');
    }
}

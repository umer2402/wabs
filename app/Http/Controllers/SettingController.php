<?php

namespace App\Http\Controllers;

use App\Http\Requests\SettingRequest;
use App\Http\Requests\WhatsAppApiSettingRequest;
use App\Models\Setting;
use App\Models\WhatsAppApiSetting;
use App\Models\WhatsAppTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('settings.edit', [
            'settings' => $this->business()->settings ?? new Setting([
                'default_currency' => config('womt.currency'),
                'default_order_status' => 'New',
            ]),
            'apiSetting' => $this->business()->apiSetting ?? new WhatsAppApiSetting([
                'api_status' => 'inactive',
            ]),
            'templates' => WhatsAppTemplate::forBusiness($this->business()->id)->orderBy('template_name')->get(),
        ]);
    }

    public function update(SettingRequest $request): RedirectResponse
    {
        $this->business()->settings()->updateOrCreate(
            ['business_id' => $this->business()->id],
            $request->validated()
        );

        return redirect()
            ->route('settings.edit')
            ->with('success', 'Settings updated successfully.');
    }

    public function updateApi(WhatsAppApiSettingRequest $request): RedirectResponse
    {
        $this->business()->apiSetting()->updateOrCreate(
            ['business_id' => $this->business()->id],
            $request->validated()
        );

        return redirect()
            ->route('settings.edit')
            ->with('success', 'WhatsApp API settings updated successfully.');
    }
}

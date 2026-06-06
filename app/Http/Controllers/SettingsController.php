<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(): View
    {
        $settings = CompanySetting::firstOrCreate(['id' => 1], ['company_name' => 'IMS Finance']);

        return view('settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $settings = CompanySetting::firstOrCreate(['id' => 1]);
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email'],
            'whatsapp_number' => ['nullable', 'string', 'max:50'],
            'invoice_footer' => ['nullable', 'string'],
            'terms_conditions' => ['nullable', 'string'],
            'whatsapp_token' => ['nullable', 'string'],
            'sms_api_key' => ['nullable', 'string'],
        ]);
        $settings->update([
            ...collect($data)->except(['whatsapp_token', 'sms_api_key'])->all(),
            'integrations' => [
                'whatsapp_cloud_api_token' => $data['whatsapp_token'] ?? null,
                'sms_api_key' => $data['sms_api_key'] ?? null,
            ],
        ]);

        return back()->with('success', 'Company settings updated.');
    }
}

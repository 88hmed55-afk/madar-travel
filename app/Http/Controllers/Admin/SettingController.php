<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use App\Models\Currency;
use App\Models\IntegrationAccount;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

final class SettingController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->can('manage.settings'), 403);

        return view('admin.settings.index', [
            'company' => CompanySetting::with('baseCurrency')->first(),
            'settings' => SystemSetting::orderBy('group')->orderBy('key')->get(),
            'currencies' => Currency::where('is_active', true)->orderBy('code')->get(),
            'integrationAccounts' => IntegrationAccount::orderBy('purpose')->get(),
        ]);
    }

    public function update(Request $request)
    {
        abort_unless(auth()->user()->can('manage.settings'), 403);
        $data = $request->validate([
            'company_name' => ['nullable', 'string', 'max:200'],
            'company_name_ar' => ['nullable', 'string', 'max:200'],
            'legal_name' => ['nullable', 'string', 'max:200'],
            'base_currency_id' => ['nullable', 'integer', 'exists:currencies,id'],
            'timezone' => ['nullable', 'string', 'max:64'],
            'locale' => ['nullable', 'in:ar,en'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'address' => ['nullable', 'string', 'max:1000'],
            'working_hours' => ['nullable', 'string', 'max:500'],
            'settings' => ['nullable', 'array'],
            'settings.*' => ['nullable', 'string', 'max:2000'],
            'integration_status' => ['nullable', 'array'],
            'integration_status.*' => ['nullable', 'in:disabled,sandbox,live'],
            'credentials_reference' => ['nullable', 'array'],
            'credentials_reference.*' => ['nullable', 'string', 'max:150'],
        ]);

        $company = CompanySetting::first();
        if ($company) {
            $company->update(array_filter($data, fn ($key) => ! in_array($key, ['settings', 'integration_status', 'credentials_reference'], true), ARRAY_FILTER_USE_KEY));
        }

        foreach ($data['settings'] ?? [] as $key => $value) {
            $setting = SystemSetting::where('key', $key)->first();
            if (! $setting) {
                continue; // Only administrator-managed, pre-declared keys can be changed.
            }
            $setting->update(['value' => $value, 'updated_by' => auth()->id()]);
            Cache::forget('madar.setting.'.$key);
        }

        foreach ($data['integration_status'] ?? [] as $id => $status) {
            IntegrationAccount::whereKey((int) $id)->update(['status' => $status]);
        }

        if (! empty($data['credentials_reference'])) {
            abort_unless(auth()->user()->can('manage.secrets'), 403);
            foreach ($data['credentials_reference'] as $id => $reference) {
                IntegrationAccount::whereKey((int) $id)->update(['credentials_reference' => $reference ?: null]);
            }
        }

        madar_audit('settings.updated', $company ?: null, null, [
            'keys' => array_keys($data['settings'] ?? []),
            'integrations' => array_keys($data['integration_status'] ?? []),
        ], 'Settings updated; credentials are stored as external references only.');

        return back()->with('success', __('messages.saved'));
    }
}

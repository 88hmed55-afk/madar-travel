@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.settings.title'))

@section('content')
    <x-section-heading :title="__('messages.admin.settings.title')" />

    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
        @csrf
        @method('PATCH')

        <section class="card-pad">
            <h2 class="text-base font-bold text-primary">{{ __('messages.admin.settings.general') }}</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <x-field name="company_name" :label="__('messages.admin.settings.company_name')" :value="old('company_name', data_get($company, 'company_name'))" />
                <x-field name="company_name_ar" :label="__('messages.admin.settings.company_name_ar')" :value="old('company_name_ar', data_get($company, 'company_name_ar'))" />
                <x-field name="legal_name" :label="__('messages.admin.settings.legal_name')" :value="old('legal_name', data_get($company, 'legal_name'))" />
                <x-field name="base_currency_id" type="select" :label="__('messages.common.currency')" :value="old('base_currency_id', data_get($company, 'base_currency_id'))" :options="$currencies->pluck('code', 'id')->all()" />
                <x-field name="timezone" :label="__('messages.admin.settings.timezone')" :value="old('timezone', data_get($company, 'timezone'))" />
                <x-field name="locale" type="select" :label="__('messages.admin.settings.locale')" :value="old('locale', data_get($company, 'locale'))" :options="['ar' => __('messages.languages.ar'), 'en' => __('messages.languages.en')]" />
                <x-field name="phone" type="tel" :label="__('messages.common.phone')" :value="old('phone', data_get($company, 'phone'))" />
                <x-field name="email" type="email" :label="__('messages.common.email')" :value="old('email', data_get($company, 'email'))" />
                <x-field name="working_hours" :label="__('messages.admin.settings.working_hours')" :value="old('working_hours', data_get($company, 'working_hours'))" />
            </div>
            <div class="mt-5">
                <x-field name="address" type="textarea" :label="__('messages.admin.settings.address')" :value="old('address', data_get($company, 'address'))" :rows="3" />
            </div>
        </section>

        <section class="card-pad">
            <h2 class="text-base font-bold text-primary">{{ __('messages.admin.settings.system') }}</h2>
            @if ($settings->isEmpty())
                <p class="muted mt-3">{{ __('messages.common.no_data') }}</p>
            @else
                <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($settings as $setting)
                        <x-field :name="'settings['.$setting->key.']'"
                                 :type="$setting->is_encrypted ? 'password' : 'text'"
                                 :label="$setting->key"
                                 :value="$setting->is_encrypted ? '' : old('settings.'.$setting->key, $setting->value)"
                                 :placeholder="$setting->is_encrypted ? __('messages.admin.settings.secret_placeholder') : null"
                                 :help="$setting->is_encrypted ? __('messages.admin.settings.secret_help') : null" />
                    @endforeach
                </div>
            @endif
        </section>

        <section class="card-pad">
            <h2 class="text-base font-bold text-primary">{{ __('messages.admin.settings.integrations') }}</h2>
            @if ($integrationAccounts->isEmpty())
                <p class="muted mt-3">{{ __('messages.common.no_data') }}</p>
            @else
                <div class="table-wrap mt-5">
                    <table class="table-madar">
                        <thead>
                            <tr>
                                <th>{{ __('messages.admin.settings.provider') }}</th>
                                <th>{{ __('messages.admin.settings.purpose') }}</th>
                                <th>{{ __('messages.admin.settings.environment') }}</th>
                                <th>{{ __('messages.common.status') }}</th>
                                <th>{{ __('messages.admin.settings.credentials_reference') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($integrationAccounts as $account)
                                <tr>
                                    <td class="font-mono text-xs text-primary" dir="ltr">{{ $account->provider }}</td>
                                    <td>{{ $account->purpose ?? __('messages.common.not_available') }}</td>
                                    <td>{{ $account->environment ?? __('messages.common.not_available') }}</td>
                                    <td>
                                        <x-field :name="'integration_status['.$account->id.']'" type="select" :value="old('integration_status.'.$account->id, $account->status)" :options="[
                                            'disabled' => 'disabled', 'sandbox' => 'sandbox', 'live' => 'live',
                                        ]" />
                                    </td>
                                    <td>
                                        <x-field :name="'credentials_reference['.$account->id.']'" :value="old('credentials_reference.'.$account->id, $account->credentials_reference)" :placeholder="__('messages.admin.settings.secret_placeholder')" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <div class="flex flex-wrap gap-2">
            <button class="btn-primary" type="submit">{{ __('messages.admin.settings.update') }}</button>
        </div>
    </form>
@endsection

<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

final class ProfileController extends Controller
{
    public function edit()
    {
        return view('customer.profile.edit', [
            'user' => auth()->user(),
            'customer' => auth()->user()->customer,
        ]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'preferred_locale' => ['required', 'in:ar,en'],
            'timezone' => ['nullable', 'string', 'max:64'],
        ]);

        $before = $user->toArray();
        $user->update($data);

        $customer = Customer::where('user_id', $user->id)->first();
        $customer?->update([
            'name' => $data['name'],
            'phone' => $data['phone'] ?? null,
            'preferred_locale' => $data['preferred_locale'],
        ]);

        madar_audit('customer.profile_updated', $user, $before, $user->refresh()->toArray(), 'Customer updated allowed profile fields only.');

        return back()->with('success', __('messages.saved'));
    }
}

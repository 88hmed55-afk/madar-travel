<?php

namespace App\Actions\Bookings;

use App\Models\BookingRequest;
use App\Models\Customer;
use App\Services\NotificationService;
use App\Support\Idempotency;
use Illuminate\Support\Facades\DB;

final class CreateBookingRequest
{
    public function __construct(private readonly NotificationService $notifications) {}

    public function handle(array $data): array
    {
        $scope = 'booking_request';
        $key = isset($data['idempotency_key']) ? Idempotency::assertKey($data['idempotency_key']) : null;

        return Idempotency::run($scope, $key, function () use ($data, $key) {
            return DB::transaction(function () use ($data, $key) {
                $email = $data['email'] ?? null;
                $phone = $data['phone'] ?? null;
                $authUserId = auth()->id();

                $customer = null;
                if ($authUserId) {
                    $customer = Customer::where('user_id', $authUserId)->first();
                }

                if (! $customer && $email) {
                    $customer = Customer::where('email', $email)->first();
                }

                if (! $customer && $phone) {
                    $customer = Customer::where('phone', $phone)->first();
                }

                if ($customer) {
                    if ($authUserId && ! $customer->user_id) {
                        $customer->user_id = $authUserId;
                        $customer->save();
                    }
                } else {
                    $customer = Customer::create([
                        'user_id' => $authUserId,
                        'customer_no' => madar_unique_reference('customers', 'customer_no', 'CUS', 9),
                        'name' => $data['contact_name'],
                        'email' => $email,
                        'phone' => $phone,
                        'preferred_locale' => $data['locale'] ?? app()->getLocale(),
                        'branch_id' => madar_current_branch_id() ?? \App\Models\Branch::first()?->id ?? 1,
                        'consents' => ['privacy' => (bool) ($data['consent'] ?? false)],
                    ]);
                }

                $branchId = madar_current_branch_id() ?? \App\Models\Branch::first()?->id ?? 1;

                $request = BookingRequest::create([
                    'public_reference' => madar_unique_reference('booking_requests', 'public_reference', 'REQ', 12),
                    'customer_id' => $customer->id,
                    'branch_id' => $branchId,
                    'service_type' => $data['service_type'],
                    'service_ref_id' => $data['service_ref_id'] ?? null,
                    'source' => $data['source'] ?? 'website',
                    'status' => 'new_request',
                    'contact_snapshot' => [
                        'name' => $data['contact_name'],
                        'email' => $email,
                        'phone' => $phone,
                        'locale' => $data['locale'] ?? app()->getLocale(),
                        'travelers' => (int) ($data['travelers_count'] ?? 1),
                        'departure_id' => $data['departure_id'] ?? null,
                        'notes' => $data['notes'] ?? null,
                    ],
                    'notes' => $data['notes'] ?? null,
                    'idempotency_key' => $key,
                ]);

                madar_audit('booking_request.created', $request, null, $request->toArray(), 'Initial booking request received; no seats deducted.');

                $adminUrl = route('admin.requests.show', [
                    'locale' => app()->getLocale(),
                    'request' => $request,
                ]);

                // A notification failure must never roll back a received booking.
                try {
                    foreach (['Reservations Agent', 'Super Admin', 'Company Admin'] as $role) {
                        $this->notifications->notifyRole($role, 'booking_request.created', [
                            'reference' => $request->public_reference,
                            'service' => $request->service_type,
                        ], $adminUrl);
                    }
                } catch (\Throwable $e) {
                    report($e);
                }

                return $request;
            });
        });
    }
}

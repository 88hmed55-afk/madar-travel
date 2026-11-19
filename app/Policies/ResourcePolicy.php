<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\BookingRequest;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Single authorization policy registered for every domain model.
 * Authorization is always enforced on the server; hiding a button is never enough.
 */
class ResourcePolicy
{
    private const PERMISSIONS = [
        'bookings' => [
            \App\Models\Booking::class, \App\Models\BookingRequest::class, \App\Models\Traveler::class,
            \App\Models\Quote::class, \App\Models\QuoteItem::class, \App\Models\BookingItem::class,
            \App\Models\BookingTraveler::class, \App\Models\BookingStatusHistory::class,
            \App\Models\BookingPolicyAcceptance::class, \App\Models\CancellationPolicy::class,
            \App\Models\SeatAllocation::class, \App\Models\InventoryMovement::class,
        ],
        'finance' => [
            \App\Models\Payment::class, \App\Models\PaymentReview::class, \App\Models\PaymentEvidence::class,
            \App\Models\PaymentMethod::class, \App\Models\Refund::class, \App\Models\Invoice::class,
            \App\Models\InvoiceItem::class, \App\Models\FinancialAdjustment::class,
            \App\Models\Currency::class, \App\Models\ExchangeRate::class, \App\Models\TaxRule::class,
            \App\Models\FeeRule::class, \App\Models\Coupon::class, \App\Models\CouponRedemption::class,
        ],
        'suppliers' => [
            \App\Models\Supplier::class, \App\Models\SupplierContact::class, \App\Models\SupplierService::class,
            \App\Models\SupplierRequest::class, \App\Models\FlightSearchRequest::class, \App\Models\FlightOffer::class,
            \App\Models\FlightSegment::class, \App\Models\FlightTicket::class, \App\Models\HotelSearchRequest::class,
            \App\Models\HotelOffer::class, \App\Models\HotelConfirmation::class, \App\Models\ServiceType::class,
            \App\Models\ServiceProduct::class, \App\Models\ServiceOrder::class, \App\Models\ServiceOrderDocument::class,
        ],
        'users' => [
            \App\Models\User::class, \App\Models\Branch::class, \App\Models\Customer::class,
        ],
        'settings' => [
            \App\Models\CompanySetting::class, \App\Models\SystemSetting::class, \App\Models\IntegrationAccount::class,
            \App\Models\IntegrationLog::class, \App\Models\NotificationTemplate::class, \App\Models\Notification::class,
            \App\Models\ActivityLog::class,
        ],
    ];

    public function before(User $user, string $ability): ?bool
    {
        if ($user->status !== 'active') {
            return false;
        }

        return $user->hasRole('Super Admin') ? true : null;
    }

    public function viewAny(User $user, string $modelClass): bool
    {
        return $user->hasPermissionTo($this->permissionFor($modelClass));
    }

    public function view(User $user, $model, string $modelClass = null): bool
    {
        $modelClass ??= get_class($model);

        if ($this->isOwner($user, $model)) {
            return true;
        }

        if ($this->permissionFor($modelClass) === 'manage.finance' && $user->hasRole('Content Editor')) {
            return false;
        }

        return $user->hasPermissionTo($this->permissionFor($modelClass));
    }

    public function create(User $user, string $modelClass): bool
    {
        return $user->hasPermissionTo($this->permissionFor($modelClass));
    }

    public function update(User $user, $model, string $modelClass = null): bool
    {
        $modelClass ??= get_class($model);

        return $user->hasPermissionTo($this->permissionFor($modelClass));
    }

    public function delete(User $user, $model, string $modelClass = null): Response
    {
        $modelClass ??= get_class($model);

        if (in_array($modelClass, [
            Booking::class, BookingRequest::class, Payment::class, \App\Models\Invoice::class, \App\Models\Refund::class,
        ], true)) {
            return Response::deny('Financial and booking records are append-only; use a documented reversal instead.');
        }

        return $user->hasPermissionTo($this->permissionFor($modelClass))
            ? Response::allow()
            : Response::deny('You do not have permission to delete this record.');
    }

    public function approve(User $user, $model): bool
    {
        return $user->hasPermissionTo('approve.finance') || $user->hasRole('Super Admin');
    }

    protected function permissionFor(string $modelClass): string
    {
        foreach (self::PERMISSIONS as $permission => $classes) {
            if (in_array($modelClass, $classes, true) || is_subclass_of($modelClass, $classes[0])) {
                return 'manage.'.$permission;
            }
        }

        return 'manage.content';
    }

    protected function isOwner(User $user, $model): bool
    {
        if ($model instanceof Booking && $model->customer?->user_id === $user->id) {
            return true;
        }

        if ($model instanceof BookingRequest && $model->customer?->user_id === $user->id) {
            return true;
        }

        if ($model instanceof Customer && $model->user_id === $user->id) {
            return true;
        }

        if ($model instanceof Payment && $model->booking?->customer?->user_id === $user->id) {
            return true;
        }

        return false;
    }
}

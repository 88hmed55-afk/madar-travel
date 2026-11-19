<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingRequest;
use App\Models\Notification;

final class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $customer = $user->customer;

        $bookings = Booking::query()
            ->with(['currency', 'items'])
            ->whereHas('customer', fn ($q) => $q->where('user_id', $user->id))
            ->latest()
            ->limit(8)
            ->get();

        $requests = BookingRequest::query()
            ->whereHas('customer', fn ($q) => $q->where('user_id', $user->id))
            ->latest()
            ->limit(8)
            ->get();

        $notifications = Notification::query()
            ->where('recipient_type', $user->getMorphClass())
            ->where('recipient_id', $user->id)
            ->latest()
            ->limit(8)
            ->get();

        return view('customer.dashboard', compact('bookings', 'requests', 'notifications', 'customer'));
    }
}

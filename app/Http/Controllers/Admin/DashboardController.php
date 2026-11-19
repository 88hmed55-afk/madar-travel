<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingRequest;
use App\Models\DepartureInventory;
use App\Models\Notification;
use App\Models\Payment;

final class DashboardController extends Controller
{
    public function index()
    {
        $branchId = madar_current_branch_id();

        $scope = function ($query) use ($branchId) {
            return $branchId ? $query->where('branch_id', $branchId) : $query;
        };

        $requests = BookingRequest::query()->where('status', 'new_request');
        $bookings = Booking::query()->whereIn('status', ['quote_pending', 'quote_sent', 'awaiting_payment', 'payment_review', 'confirmed']);
        $payments = Payment::query()->whereIn('status', ['submitted', 'under_review']);

        $stats = [
            'new_requests' => $scope(clone $requests)->count(),
            'open_bookings' => $scope(clone $bookings)->count(),
            'payments_to_review' => $payments->count(),
            'low_inventory' => DepartureInventory::query()
                ->whereRaw('total_capacity - held_count - confirmed_count <= 3')
                ->count(),
        ];

        $recentRequests = $scope(BookingRequest::query())->with('customer')->latest()->limit(8)->get();
        $recentBookings = $scope(Booking::query())->with(['customer', 'currency'])->latest()->limit(8)->get();
        $recentPayments = Payment::with(['booking.customer', 'currency'])->latest()->limit(8)->get();
        $lowInventory = DepartureInventory::with('departure.package')
            ->whereRaw('total_capacity - held_count - confirmed_count <= 3')
            ->limit(8)
            ->get();

        $notifications = Notification::query()
            ->where('recipient_type', auth()->user()->getMorphClass())
            ->where('recipient_id', auth()->id())
            ->latest()
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact(
            'stats', 'recentRequests', 'recentBookings', 'recentPayments', 'lowInventory', 'notifications'
        ));
    }
}

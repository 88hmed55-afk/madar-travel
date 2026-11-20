<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Bookings\CancelBooking;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingStatusHistory;
use App\Models\User;
use Illuminate\Http\Request;

final class BookingController extends Controller
{
    public function __construct(private readonly CancelBooking $cancel) {}

    public function index(Request $request)
    {
        $query = madar_branch_scope(Booking::with(['customer', 'currency', 'assignee']));
        foreach (['status', 'payment_status', 'supplier_status'] as $field) {
            if ($request->filled($field)) {
                $query->where($field, $request->string($field)->toString());
            }
        }
        if ($request->filled('q')) {
            $search = '%'.$request->string('q')->toString().'%';
            $query->where(function ($q) use ($search) {
                $q->where('booking_no', 'like', $search)
                    ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', $search)->orWhere('email', 'like', $search));
            });
        }

        $bookings = $query->latest()->paginate(config('madar.pagination'))->withQueryString();
        $filters = $request->only(['status', 'payment_status', 'supplier_status', 'q']);

        return view('admin.bookings.index', compact('bookings', 'filters'));
    }

    public function show(Booking $booking)
    {
        abort_unless(auth()->user()->can('view', $booking), 403);
        madar_assert_branch($booking);
        $booking->load([
            'customer', 'currency', 'branch', 'assignee', 'items', 'statusHistory',
            'quotes.items', 'payments.method', 'payments.reviews', 'payments.evidence.media',
            'invoices.items', 'refunds', 'seatAllocations', 'policyAcceptances',
            'serviceOrders', 'supplierRequests', 'flightSearchRequests', 'hotelSearchRequests',
        ]);

        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        abort_unless(auth()->user()->can('manage.bookings'), 403);
        madar_assert_branch($booking);
        $data = $request->validate([
            'status' => ['required', 'in:quote_pending,quote_sent,awaiting_payment,payment_review,confirmed,in_progress,completed,cancelled,rejected'],
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        if (in_array($booking->status, ['cancelled', 'completed', 'rejected'], true)) {
            return back()->with('error', __('messages.terminal_status'));
        }

        $before = $booking->status;
        $booking->update(['status' => $data['status']]);
        $booking->addStatus($data['status'], $data['reason'] ?? null);
        madar_audit('booking.status_changed', $booking, ['status' => $before], ['status' => $data['status']], $data['reason'] ?? null);

        return back()->with('success', __('messages.saved'));
    }

    public function assign(Request $request, Booking $booking)
    {
        abort_unless(auth()->user()->can('manage.bookings'), 403);
        madar_assert_branch($booking);
        $data = $request->validate(['assigned_to' => ['required', 'integer', 'exists:users,id']]);

        $before = $booking->assigned_to;
        $booking->update(['assigned_to' => $data['assigned_to']]);
        madar_audit('booking.assigned', $booking, ['assigned_to' => $before], ['assigned_to' => $data['assigned_to']], null);

        return back()->with('success', __('messages.saved'));
    }

    public function cancel(Request $request, Booking $booking)
    {
        abort_unless(auth()->user()->can('manage.bookings'), 403);
        madar_assert_branch($booking);
        $data = $request->validate(['reason' => ['required', 'string', 'max:500']]);

        try {
            $this->cancel->handle($booking->id, $data['reason']);
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', __('messages.booking_cancelled'));
    }
}

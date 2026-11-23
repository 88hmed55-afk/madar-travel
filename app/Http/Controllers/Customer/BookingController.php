<?php

namespace App\Http\Controllers\Customer;

use App\Actions\Bookings\CancelBooking;
use App\Actions\Quotes\AcceptQuote;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingRequest;
use App\Models\Quote;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

final class BookingController extends Controller
{
    public function __construct(
        private readonly AcceptQuote $acceptQuote,
        private readonly CancelBooking $cancelBooking
    ) {}

    public function index()
    {
        $userId = auth()->id();
        $user = auth()->user();
        $customerId = $user?->customer?->id;

        $bookings = Booking::query()
            ->with(['currency', 'customer'])
            ->where(function ($q) use ($userId, $customerId) {
                $q->whereHas('customer', fn ($sq) => $sq->where('user_id', $userId));
                if ($customerId) {
                    $q->orWhere('customer_id', $customerId);
                }
            })
            ->latest()
            ->paginate(config('madar.pagination'), ['*'], 'bookings_page');

        $requests = BookingRequest::query()
            ->with(['booking', 'customer'])
            ->where(function ($q) use ($userId, $customerId) {
                $q->whereHas('customer', fn ($sq) => $sq->where('user_id', $userId));
                if ($customerId) {
                    $q->orWhere('customer_id', $customerId);
                }
            })
            ->latest()
            ->paginate(config('madar.pagination'), ['*'], 'requests_page');

        return view('customer.bookings.index', compact('bookings', 'requests'));
    }

    public function show(Booking $booking)
    {
        $this->authorizeOwner($booking);
        $booking->load([
            'currency', 'customer', 'items', 'statusHistory', 'quotes.items',
            'payments.method', 'payments.evidence', 'invoices.items', 'refunds',
            'seatAllocations', 'policyAcceptances',
        ]);

        return view('customer.bookings.show', compact('booking'));
    }

    public function acceptQuote(Request $request, Quote $quote)
    {
        $this->authorizeOwner($quote->booking);
        $quote->load('booking');

        $key = $request->input('idempotency_key') ?: Str::uuid()->toString();

        try {
            $this->acceptQuote->handle($quote->id, $key);
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', __('messages.quote_accepted'));
    }

    public function cancel(Request $request, Booking $booking)
    {
        $this->authorizeOwner($booking);
        $data = $request->validate(['reason' => ['required', 'string', 'max:500']]);

        try {
            $result = $this->cancelBooking->handle($booking->id, $data['reason']);
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        $message = $result['refund_percent'] !== null
            ? __('messages.booking_cancelled_with_policy', ['percent' => $result['refund_percent']])
            : __('messages.booking_cancelled');

        return back()->with('success', $message);
    }

    private function authorizeOwner(Booking $booking): void
    {
        abort_unless($booking->customer?->user_id === auth()->id(), 403, __('messages.forbidden'));
    }
}

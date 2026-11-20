<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Quotes\IssueQuote;
use App\Http\Controllers\Controller;
use App\Http\Requests\IssueQuoteRequest;
use App\Models\Booking;
use App\Models\CancellationPolicy;
use App\Models\Currency;
use App\Models\Departure;
use App\Models\Quote;
use App\Services\NotificationService;
use Illuminate\Http\Request;

final class QuoteController extends Controller
{
    public function __construct(
        private readonly IssueQuote $issueQuote,
        private readonly NotificationService $notifications
    ) {}

    public function index(Request $request)
    {
        $query = madar_branch_scope(Quote::with(['booking.customer', 'currency', 'creator']), 'booking');
        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }
        $quotes = $query->latest()->paginate(config('madar.pagination'))->withQueryString();

        return view('admin.quotes.index', ['quotes' => $quotes, 'filters' => $request->only('status')]);
    }

    public function create(Booking $booking)
    {
        abort_unless(auth()->user()->can('manage.bookings'), 403);
        madar_assert_branch($booking);

        return view('admin.quotes.form', [
            'booking' => $booking->load(['customer', 'currency']),
            'quote' => null,
            'currencies' => Currency::where('is_active', true)->orderBy('code')->get(),
            'departures' => Departure::with(['package.translations', 'prices'])->where('sale_open', true)->limit(100)->get(),
            'policies' => CancellationPolicy::where('is_active', true)->get(),
        ]);
    }

    public function store(IssueQuoteRequest $request, Booking $booking)
    {
        abort_unless(auth()->user()->can('manage.bookings'), 403);
        madar_assert_branch($booking);
        $data = $request->validated();
        $data['booking_id'] = $booking->id;

        try {
            $quote = $this->issueQuote->handle($data);
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.quotes.show', $quote)->with('success', __('messages.quote_created'));
    }

    public function show(Quote $quote)
    {
        abort_unless(auth()->user()->can('view', $quote), 403);
        madar_assert_branch($quote);
        $quote->load(['booking.customer', 'currency', 'items', 'creator']);

        return view('admin.quotes.show', compact('quote'));
    }

    public function send(Quote $quote)
    {
        abort_unless(auth()->user()->can('manage.bookings'), 403);
        madar_assert_branch($quote);
        abort_unless($quote->status === 'draft', 403, __('messages.invalid_state'));

        $booking = $quote->booking()->lockForUpdate()->firstOrFail();

        $quote->update(['status' => 'sent']);
        $booking->update([
            'status' => 'quote_sent',
            'subtotal' => $quote->subtotal,
            'fees' => $quote->fees,
            'tax' => $quote->taxes,
            'discount' => $quote->discount,
            'total' => $quote->total,
            'fx_snapshot' => $quote->fx_snapshot,
            'terms_snapshot' => $quote->terms_snapshot,
            'cancellation_policy_id' => $booking->cancellation_policy_id,
        ]);
        $booking->addStatus('quote_sent', 'Quote '.$quote->quote_no.' sent');
        madar_audit('quote.sent', $quote, ['status' => 'draft'], ['status' => 'sent'], 'Quote sent with immutable price snapshot.');

        if ($booking->customer?->user_id) {
            $this->notifications->notifyUser($booking->customer->user_id, 'quote.sent', [
                'reference' => $booking->booking_no,
                'quote' => $quote->quote_no,
            ], route('customer.bookings.show', $booking));
        }

        return back()->with('success', __('messages.quote_sent'));
    }
}

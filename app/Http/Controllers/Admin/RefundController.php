<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Payments\ProcessRefund;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProcessRefundRequest;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Refund;
use Illuminate\Http\Request;

final class RefundController extends Controller
{
    public function __construct(private readonly ProcessRefund $processRefund) {}

    public function index(Request $request)
    {
        abort_unless(auth()->user()->can('manage.finance'), 403);

        $query = madar_branch_scope(Refund::with(['booking.customer', 'currency', 'payment']), 'booking');
        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }
        $refunds = $query->latest()->paginate(config('madar.pagination'))->withQueryString();

        return view('admin.refunds.index', [
            'refunds' => $refunds,
            'filters' => $request->only('status'),
        ]);
    }

    public function create(Booking $booking)
    {
        abort_unless(auth()->user()->can('manage.finance'), 403);
        madar_assert_branch($booking);

        return view('admin.refunds.form', [
            'booking' => $booking->load(['customer', 'currency']),
            'payments' => $booking->payments()->where('status', 'verified')->get(),
            'refund' => null,
        ]);
    }

    public function store(ProcessRefundRequest $request, Booking $booking)
    {
        abort_unless(auth()->user()->can('approve.refunds'), 403);
        madar_assert_branch($booking);
        $data = $request->validated();
        $data['booking_id'] = $booking->id;

        $payment = Payment::findOrFail($data['payment_id']);
        abort_unless((int) $payment->booking_id === (int) $booking->id, 404);
        madar_assert_branch($payment->booking);

        try {
            $refund = $this->processRefund->handle($data);
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.refunds.index')->with('success', __('messages.refund_processed'));
    }
}

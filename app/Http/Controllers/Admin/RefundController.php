<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Payments\ProcessRefund;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProcessRefundRequest;
use App\Models\Booking;
use App\Models\Refund;
use Illuminate\Http\Request;

final class RefundController extends Controller
{
    public function __construct(private readonly ProcessRefund $processRefund) {}

    public function index(Request $request)
    {
        abort_unless(auth()->user()->can('manage.finance'), 403);

        $query = Refund::with(['booking.customer', 'currency', 'payment']);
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

        return view('admin.refunds.form', [
            'booking' => $booking->load(['customer', 'currency']),
            'payments' => $booking->payments()->where('status', 'verified')->get(),
            'refund' => null,
        ]);
    }

    public function store(ProcessRefundRequest $request, Booking $booking)
    {
        abort_unless(auth()->user()->can('approve.refunds'), 403);
        $data = $request->validated();
        $data['booking_id'] = $booking->id;

        try {
            $refund = $this->processRefund->handle($data);
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.refunds.index')->with('success', __('messages.refund_processed'));
    }
}

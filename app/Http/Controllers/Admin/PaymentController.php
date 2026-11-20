<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Payments\ReviewPayment;
use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewPaymentRequest;
use App\Models\Payment;
use Illuminate\Http\Request;

final class PaymentController extends Controller
{
    public function __construct(private readonly ReviewPayment $review) {}

    public function index(Request $request)
    {
        abort_unless(auth()->user()->can('manage.finance'), 403);

        $query = madar_branch_scope(Payment::with(['booking.customer', 'currency', 'method']), 'booking');
        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }
        $payments = $query->latest()->paginate(config('madar.pagination'))->withQueryString();

        return view('admin.payments.index', [
            'payments' => $payments,
            'filters' => $request->only('status'),
        ]);
    }

    public function show(Payment $payment)
    {
        abort_unless(auth()->user()->can('view', $payment), 403);
        madar_assert_branch($payment);
        $payment->load(['booking.customer', 'currency', 'method', 'reviews.reviewer', 'evidence.media', 'refunds']);

        return view('admin.payments.show', compact('payment'));
    }

    public function review(ReviewPaymentRequest $request, Payment $payment)
    {
        abort_unless(auth()->user()->can('manage.finance'), 403);
        madar_assert_branch($payment);
        $data = $request->validated();

        if (in_array($data['decision'], ['approve', 'reject'], true)) {
            abort_unless(auth()->user()->can('approve.finance'), 403);
        }

        try {
            $this->review->handle($payment->id, $data['decision'], $data['reason'] ?? null);
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', __('messages.saved'));
    }
}

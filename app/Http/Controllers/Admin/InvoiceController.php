<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Payments\IssueInvoice;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Invoice;
use Illuminate\Http\Request;

final class InvoiceController extends Controller
{
    public function __construct(private readonly IssueInvoice $issueInvoice) {}

    public function index(Request $request)
    {
        abort_unless(auth()->user()->can('manage.finance'), 403);

        $query = madar_branch_scope(Invoice::with(['booking.customer', 'currency']), 'booking');
        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }
        $invoices = $query->latest()->paginate(config('madar.pagination'))->withQueryString();

        return view('admin.invoices.index', [
            'invoices' => $invoices,
            'filters' => $request->only('status'),
        ]);
    }

    public function show(Invoice $invoice)
    {
        abort_unless(auth()->user()->can('view', $invoice), 403);
        madar_assert_branch($invoice);
        $invoice->load(['booking.customer', 'currency', 'items', 'issuer']);

        return view('admin.invoices.show', compact('invoice'));
    }

    public function store(Booking $booking)
    {
        abort_unless(auth()->user()->can('manage.finance'), 403);
        madar_assert_branch($booking);

        try {
            $invoice = $this->issueInvoice->handle($booking->id);
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.invoices.show', $invoice)->with('success', __('messages.invoice_created'));
    }
}

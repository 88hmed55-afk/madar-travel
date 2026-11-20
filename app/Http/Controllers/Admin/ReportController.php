<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\DepartureInventory;
use App\Models\Payment;
use App\Models\SupplierRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class ReportController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(auth()->user()->can('manage.bookings') || auth()->user()->can('manage.finance'), 403);

        $type = in_array($request->string('type')->toString(), ['bookings', 'revenue', 'payments', 'occupancy', 'suppliers'], true)
            ? $request->string('type')->toString()
            : 'bookings';

        [$columns, $rows] = $this->build($type, $request);

        return view('admin.reports.index', [
            'report' => ['type' => $type, 'columns' => $columns, 'rows' => $rows],
            'filters' => $request->only(['type', 'from', 'to']),
        ]);
    }

    public function export(Request $request)
    {
        abort_unless(auth()->user()->can('manage.bookings') || auth()->user()->can('manage.finance'), 403);

        $type = in_array($request->string('type')->toString(), ['bookings', 'revenue', 'payments', 'occupancy', 'suppliers'], true)
            ? $request->string('type')->toString()
            : 'bookings';
        [$columns, $rows] = $this->build($type, $request);

        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, array_values($columns));
        foreach ($rows as $row) {
            fputcsv($handle, $row);
        }
        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);

        return response($content, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="madar-'.$type.'-'.now()->format('Ymd').'.csv"',
        ]);
    }

    private function build(string $type, Request $request): array
    {
        $from = $request->date('from')?->startOfDay();
        $to = $request->date('to')?->endOfDay();

        return match ($type) {
            'revenue' => $this->revenue($from, $to),
            'payments' => $this->payments($from, $to),
            'occupancy' => $this->occupancy(),
            'suppliers' => $this->suppliers($from, $to),
            default => $this->bookings($from, $to),
        };
    }

    private function bookings($from, $to): array
    {
        $query = madar_branch_scope(Booking::with(['customer', 'currency']))->latest();
        $from && $query->where('created_at', '>=', $from);
        $to && $query->where('created_at', '<=', $to);

        return [
            ['No', 'Customer', 'Status', 'Payment', 'Currency', 'Total', 'Created'],
            $query->limit(500)->get()->map(fn ($b) => [
                $b->booking_no, $b->customer?->name, $b->status, $b->payment_status,
                $b->currency?->code, $b->total, $b->created_at?->toDateString(),
            ])->all(),
        ];
    }

    private function revenue($from, $to): array
    {
        $query = madar_branch_scope(Payment::with('currency')->where('status', 'verified'), 'booking');
        $from && $query->where('created_at', '>=', $from);
        $to && $query->where('created_at', '<=', $to);

        return [
            ['Payment no', 'Booking', 'Currency', 'Amount', 'Base amount', 'Received'],
            $query->limit(500)->get()->map(fn ($p) => [
                $p->payment_no, $p->booking?->booking_no, $p->currency?->code,
                $p->amount, $p->base_amount, $p->received_at?->toDateString(),
            ])->all(),
        ];
    }

    private function payments($from, $to): array
    {
        $branchId = madar_current_branch_id();
        $query = DB::table('payments')
            ->join('bookings', 'bookings.id', '=', 'payments.booking_id')
            ->join('currencies', 'currencies.id', '=', 'payments.currency_id')
            ->select(
                'payments.status',
                'currencies.code AS currency',
                DB::raw('COUNT(*) AS count'),
                DB::raw('SUM(payments.amount) AS amount')
            )
            ->groupBy('payments.status', 'currencies.code');

        if ($branchId) {
            $query->where('bookings.branch_id', $branchId);
        }
        $from && $query->where('payments.created_at', '>=', $from);
        $to && $query->where('payments.created_at', '<=', $to);

        return [
            ['Status', 'Currency', 'Count', 'Amount (currency)'],
            $query->get()->map(fn ($row) => [$row->status, $row->currency, $row->count, $row->amount])->all(),
        ];
    }

    private function occupancy(): array
    {
        return [
            ['Departure', 'Capacity', 'Held', 'Confirmed', 'Available'],
            madar_branch_scope(DepartureInventory::with('departure.package'), 'departure')
                ->limit(500)->get()->map(fn ($i) => [
                    $i->departure?->code,
                    $i->total_capacity,
                    $i->held_count,
                    $i->confirmed_count,
                    max(0, $i->total_capacity - $i->held_count - $i->confirmed_count),
                ])->all(),
        ];
    }

    private function suppliers($from, $to): array
    {
        $query = madar_branch_scope(SupplierRequest::with('supplier'), 'booking');
        $from && $query->where('created_at', '>=', $from);
        $to && $query->where('created_at', '<=', $to);

        return [
            ['Supplier', 'Type', 'Status', 'Reference', 'Created'],
            $query->limit(500)->get()->map(fn ($r) => [
                $r->supplier?->name, $r->request_type, $r->status, $r->external_reference, $r->created_at?->toDateString(),
            ])->all(),
        ];
    }
}

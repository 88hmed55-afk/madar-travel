<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceOrder;
use App\Models\Supplier;
use Illuminate\Http\Request;

final class ServiceDeskController extends Controller
{
    public function index(Request $request)
    {
        $query = madar_branch_scope(ServiceOrder::with(['booking.customer', 'product', 'supplier']), 'booking');
        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }
        $orders = $query->latest()->paginate(config('madar.pagination'))->withQueryString();

        return view('admin.services.index', [
            'orders' => $orders,
            'filters' => $request->only('status'),
        ]);
    }

    public function show(ServiceOrder $order)
    {
        madar_assert_branch($order);
        $order->load(['booking.customer', 'product.serviceType', 'supplier', 'documents.media']);

        return view('admin.services.show', [
            'order' => $order,
            'suppliers' => Supplier::where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, ServiceOrder $order)
    {
        abort_unless(auth()->user()->can('manage.suppliers'), 403);
        madar_assert_branch($order);
        $data = $request->validate([
            'status' => ['required', 'in:requested,in_progress,awaiting_documents,submitted,confirmed,rejected,cancelled'],
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'external_reference' => ['nullable', 'string', 'max:120'],
        ]);

        $before = $order->toArray();
        $order->update($data);
        madar_audit('service_order.updated', $order, $before, $order->refresh()->toArray(), null);

        return back()->with('success', __('messages.saved'));
    }
}

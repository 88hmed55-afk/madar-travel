<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use App\Models\SupplierRequest;
use Illuminate\Http\Request;

final class SupplierController extends Controller
{
    public function show(Supplier $supplier)
    {
        $supplier->load(['contacts', 'services.serviceType', 'requests.booking', 'country']);

        return view('admin.suppliers.show', compact('supplier'));
    }

    public function updateRequest(Request $request, SupplierRequest $supplierRequest)
    {
        abort_unless(auth()->user()->can('manage.suppliers'), 403);
        $data = $request->validate([
            'status' => ['required', 'in:pending,sent,confirmed,rejected,cancelled'],
            'external_reference' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $before = $supplierRequest->toArray();
        $supplierRequest->update($data + ['handled_by' => auth()->id()]);
        madar_audit('supplier_request.updated', $supplierRequest, $before, $supplierRequest->refresh()->toArray(), null);

        return back()->with('success', __('messages.saved'));
    }
}

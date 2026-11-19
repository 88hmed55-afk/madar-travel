<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Traveler;
use Illuminate\Http\Request;

final class CrmController extends Controller
{
    public function customers(Request $request)
    {
        $query = Customer::with('branch');
        if ($branchId = madar_current_branch_id()) {
            $query->where('branch_id', $branchId);
        }
        if ($request->filled('q')) {
            $search = '%'.$request->string('q')->toString().'%';
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', $search)
                    ->orWhere('email', 'like', $search)
                    ->orWhere('phone', 'like', $search)
                    ->orWhere('customer_no', 'like', $search);
            });
        }
        $customers = $query->latest()->paginate(config('madar.pagination'))->withQueryString();

        return view('admin.customers.index', ['customers' => $customers, 'filters' => $request->only('q')]);
    }

    public function customer(Customer $customer)
    {
        $customer->load(['user', 'branch', 'bookings.currency', 'bookingRequests', 'travelers']);

        return view('admin.customers.show', ['customer' => $customer]);
    }

    public function travelers(Request $request)
    {
        $query = Traveler::with('customer');
        if ($request->filled('q')) {
            $search = '%'.$request->string('q')->toString().'%';
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', $search)->orWhere('last_name', 'like', $search);
            });
        }
        $travelers = $query->latest()->paginate(config('madar.pagination'))->withQueryString();

        // Document numbers are intentionally never selected or exposed in this list.
        return view('admin.travelers.index', ['travelers' => $travelers, 'filters' => $request->only('q')]);
    }
}

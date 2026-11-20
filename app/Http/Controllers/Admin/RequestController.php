<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Bookings\ConvertRequestToBooking;
use App\Http\Controllers\Controller;
use App\Models\BookingRequest;
use Illuminate\Http\Request;

final class RequestController extends Controller
{
    public function __construct(private readonly ConvertRequestToBooking $convert) {}

    public function index(Request $request)
    {
        $query = madar_branch_scope(BookingRequest::with(['customer', 'assignee']));
        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }
        if ($request->filled('q')) {
            $search = '%'.$request->string('q')->toString().'%';
            $query->where(function ($q) use ($search) {
                $q->where('public_reference', 'like', $search)
                    ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', $search)->orWhere('email', 'like', $search));
            });
        }

        $requests = $query->latest()->paginate(config('madar.pagination'))->withQueryString();
        $filters = $request->only(['status', 'q']);

        return view('admin.requests.index', compact('requests', 'filters'));
    }

    public function show(BookingRequest $request)
    {
        abort_unless(auth()->user()->can('view', $request), 403);
        madar_assert_branch($request);
        $request->load(['customer', 'assignee', 'booking', 'branch']);

        return view('admin.requests.show', ['request' => $request]);
    }

    public function convert(BookingRequest $request)
    {
        abort_unless(auth()->user()->can('manage.bookings'), 403);
        madar_assert_branch($request);
        try {
            $booking = $this->convert->handle($request->id);
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.bookings.show', $booking)->with('success', __('messages.request_converted'));
    }

    public function reject(Request $httpRequest, BookingRequest $request)
    {
        abort_unless(auth()->user()->can('manage.bookings'), 403);
        madar_assert_branch($request);
        $data = $httpRequest->validate(['reason' => ['required', 'string', 'max:500']]);

        $before = $request->status;
        $request->update(['status' => 'rejected', 'notes' => $request->notes."\n".$data['reason']]);
        madar_audit('booking_request.rejected', $request, ['status' => $before], ['status' => 'rejected'], $data['reason']);

        return back()->with('success', __('messages.saved'));
    }
}

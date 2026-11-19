<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

final class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::query()
            ->where('recipient_type', auth()->user()->getMorphClass())
            ->where('recipient_id', auth()->id())
            ->latest()
            ->paginate(config('madar.pagination'));

        return view('customer.notifications.index', compact('notifications'));
    }

    public function read(Request $request, Notification $notification)
    {
        abort_unless($notification->recipient_type === auth()->user()->getMorphClass()
            && $notification->recipient_id === auth()->id(), 403);

        $notification->update(['status' => 'read', 'read_at' => now()]);

        return back()->with('success', __('messages.saved'));
    }
}

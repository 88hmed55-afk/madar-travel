<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

final class NotificationController extends Controller
{
    public function __construct(private readonly NotificationService $notifications) {}

    public function index(Request $request)
    {
        $query = Notification::query();
        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }
        $notifications = $query->latest()->paginate(config('madar.pagination'))->withQueryString();

        return view('admin.notifications.index', [
            'notifications' => $notifications,
            'filters' => $request->only('status'),
        ]);
    }

    public function create()
    {
        return view('admin.notifications.form', [
            'notification' => null,
            'roles' => Role::orderBy('name')->pluck('name', 'name'),
        ]);
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->can('manage.settings'), 403);
        $data = $request->validate([
            'role' => ['required', 'string', 'exists:roles,name'],
            'event_key' => ['required', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:190'],
            'body' => ['nullable', 'string', 'max:2000'],
            'link' => ['nullable', 'string', 'max:255'],
        ]);

        $this->notifications->notifyRole($data['role'], $data['event_key'], [
            'title' => $data['title'],
            'body' => $data['body'] ?? '',
        ], $data['link'] ?? null);

        return redirect()->route('admin.notifications.index')->with('success', __('messages.saved'));
    }

    public function read(Notification $notification)
    {
        $notification->update(['status' => 'read', 'read_at' => now()]);

        return back()->with('success', __('messages.saved'));
    }
}

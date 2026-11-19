<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

final class ContactController extends Controller
{
    public function index(Request $request)
    {
        $query = ContactMessage::query();
        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }
        $messages = $query->latest()->paginate(config('madar.pagination'))->withQueryString();

        return view('admin.contacts.index', [
            'messages' => $messages,
            'filters' => $request->only('status'),
        ]);
    }

    public function show(ContactMessage $message)
    {
        return view('admin.contacts.show', compact('message'));
    }

    public function update(Request $request, ContactMessage $message)
    {
        abort_unless(auth()->user()->can('manage.bookings'), 403);
        $data = $request->validate([
            'status' => ['required', 'in:new,in_progress,resolved,archived'],
            'assigned_to' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $message->update($data);
        madar_audit('contact.updated', $message, null, $data, null);

        return back()->with('success', __('messages.saved'));
    }
}

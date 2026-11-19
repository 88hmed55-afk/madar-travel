<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\IntegrationLog;
use Illuminate\Http\Request;

final class LogController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(auth()->user()->can('manage.settings'), 403);

        $query = ActivityLog::with('actor');
        if ($request->filled('action')) {
            $query->where('action', 'like', '%'.$request->string('action')->toString().'%');
        }
        if ($request->filled('correlation')) {
            $query->where('correlation_id', $request->string('correlation')->toString());
        }
        $logs = $query->latest('occurred_at')->paginate(config('madar.pagination'))->withQueryString();
        $integrations = IntegrationLog::latest()->limit(30)->get();

        return view('admin.logs.index', [
            'logs' => $logs,
            'integrations' => $integrations,
            'filters' => $request->only(['action', 'correlation']),
        ]);
    }
}

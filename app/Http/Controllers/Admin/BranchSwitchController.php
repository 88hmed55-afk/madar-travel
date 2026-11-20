<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

final class BranchSwitchController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'branch_id' => ['nullable', 'integer'],
        ]);

        $selected = $data['branch_id'] ?? '';

        if ($selected !== '' && ! in_array((int) $selected, madar_allowed_branch_ids(), true)) {
            abort(403);
        }

        $before = session('branch_id');
        $request->session()->put('branch_id', $selected === '' ? '' : (int) $selected);

        madar_audit('branch.switched', null, ['branch_id' => $before], ['branch_id' => $request->session()->get('branch_id')], null);

        return back()->with('success', __('messages.saved'));
    }
}

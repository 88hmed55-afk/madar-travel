<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

final class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with(['customer', 'booking']);
        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }
        $reviews = $query->latest()->paginate(config('madar.pagination'))->withQueryString();

        return view('admin.reviews.index', [
            'reviews' => $reviews,
            'filters' => $request->only('status'),
        ]);
    }

    public function update(Request $request, Review $review)
    {
        abort_unless(auth()->user()->can('manage.content'), 403);
        $data = $request->validate(['status' => ['required', 'in:pending,approved,rejected']]);

        $review->update($data + ['moderated_by' => auth()->id()]);
        madar_audit('review.moderated', $review, null, $data, null);

        return back()->with('success', __('messages.saved'));
    }
}

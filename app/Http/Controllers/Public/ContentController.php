<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\CompanySetting;
use App\Models\ContactMessage;
use App\Models\Coupon;
use App\Models\Faq;
use App\Models\Page;

final class ContentController extends Controller
{
    public function offers()
    {
        $coupons = Coupon::query()
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('valid_from')->orWhere('valid_from', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('valid_to')->orWhere('valid_to', '>=', now());
            })
            ->paginate(config('madar.pagination'));

        return view('public.offers.index', compact('coupons'));
    }

    public function blog()
    {
        $posts = BlogPost::where('status', 'published')
            ->with(['translations', 'category'])
            ->latest('published_at')
            ->paginate(config('madar.pagination'));

        $categories = BlogCategory::where('status', 'active')->orderBy('name')->get();

        return view('public.blog.index', compact('posts', 'categories'));
    }

    public function blogCategory(string $slug)
    {
        $category = BlogCategory::where('slug', $slug)->where('status', 'active')->firstOrFail();
        $posts = BlogPost::where('status', 'published')
            ->where('category_id', $category->id)
            ->with('translations')
            ->latest('published_at')
            ->paginate(config('madar.pagination'));

        return view('public.blog.index', [
            'posts' => $posts,
            'categories' => BlogCategory::where('status', 'active')->orderBy('name')->get(),
            'category' => $category,
        ]);
    }

    public function blogPost(string $slug)
    {
        $post = BlogPost::where('status', 'published')
            ->with(['translations', 'category', 'author'])
            ->where(function ($q) use ($slug) {
                $q->whereHas('translations', fn ($t) => $t->where('locale', app()->getLocale())->where('slug', $slug));
            })
            ->firstOrFail();

        $related = BlogPost::where('status', 'published')
            ->where('id', '!=', $post->id)
            ->where('category_id', $post->category_id)
            ->with('translations')
            ->limit(3)
            ->get();

        return view('public.blog.show', compact('post', 'related'));
    }

    public function faq()
    {
        $faqs = Faq::where('status', 'active')
            ->with('translations')
            ->orderBy('category')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('category');

        return view('public.faq.index', compact('faqs'));
    }

    public function contact()
    {
        return view('public.contact.create', [
            'settings' => CompanySetting::with('baseCurrency')->first(),
        ]);
    }

    public function contactStore(StoreContactRequest $request)
    {
        $data = $request->validated();

        ContactMessage::create([
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'subject' => $data['subject'] ?? null,
            'message' => $data['message'],
            'locale' => app()->getLocale(),
            'status' => 'new',
        ]);

        madar_audit('contact.message_created', null, null, ['subject' => $data['subject'] ?? null], 'Contact message stored; no booking was created.');

        return back()->with('success', __('messages.message_sent'));
    }

    public function page(string $slug)
    {
        $page = Page::published()
            ->with('translations')
            ->where(function ($q) use ($slug) {
                $q->where('key', $slug)
                    ->orWhereHas('translations', fn ($t) => $t->where('locale', app()->getLocale())->where('slug', $slug));
            })
            ->firstOrFail();

        return view('public.pages.show', ['page' => $page, 'body' => madar_sanitize_html($page->body)]);
    }
}

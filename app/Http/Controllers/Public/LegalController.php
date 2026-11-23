<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

final class LegalController extends Controller
{
    /** @var array<string, string> */
    private const PAGES = [
        'terms' => 'messages.legal.terms.title',
        'privacy' => 'messages.legal.privacy.title',
        'cancellation-refund' => 'messages.legal.cancellation.title',
    ];

    public function show(string $key): View
    {
        abort_unless(array_key_exists($key, self::PAGES), 404);

        $page = Page::with('translations')->where('key', $key)->first();
        $locale = app()->getLocale();
        $translation = $page?->translations->firstWhere('locale', $locale)
            ?? $page?->translations->firstWhere('locale', config('madar.default_locale'));

        $published = $page?->status === 'published'
            && $page?->published_at instanceof Carbon
            && $page->published_at->isPast()
            && $translation
            && trim(strip_tags((string) $translation->body)) !== '';

        return view('public.legal.show', [
            'key' => $key,
            'title' => __(self::PAGES[$key]),
            'translation' => $translation,
            'body' => $published ? madar_sanitize_html($translation->body) : '',
            'published' => $published,
            'version' => (string) madar_setting($key.'_version', 'pending-owner-approval'),
            'effectiveDate' => $published ? $page->published_at : null,
        ]);
    }

    public function download(string $key): Response
    {
        abort_unless(array_key_exists($key, self::PAGES), 404);

        $page = Page::with('translations')->where('key', $key)->first();
        $locale = app()->getLocale();
        $translation = $page?->translations->firstWhere('locale', $locale)
            ?? $page?->translations->firstWhere('locale', config('madar.default_locale'));
        $published = $page?->status === 'published'
            && $page?->published_at instanceof Carbon
            && $page->published_at->isPast()
            && $translation
            && trim(strip_tags((string) $translation->body)) !== '';

        $title = __(self::PAGES[$key]);
        $version = (string) madar_setting($key.'_version', 'pending-owner-approval');
        $effective = $published ? $page->published_at->toDateString() : __('messages.legal.pending_title');
        $body = $published ? trim(preg_replace('/\n{3,}/', "\n\n", strip_tags($translation->body))) : __('messages.legal.pending_body');

        $text = "{$title}\n".__('messages.legal.version').": {$version}\n".__('messages.legal.effective_date').": {$effective}\n\n{$body}\n";

        return response($text, 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="'.$key.'.txt"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store, private',
        ]);
    }
}

<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

final class LanguageController extends Controller
{
    public function switch(Request $request, string $locale)
    {
        abort_unless(in_array($locale, config('madar.supported_locales'), true), 404);

        $request->session()->put('locale', $locale);

        return back();
    }
}

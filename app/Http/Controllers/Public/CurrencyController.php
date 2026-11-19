<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use Illuminate\Http\Request;

final class CurrencyController extends Controller
{
    public function switch(Request $request, string $currency)
    {
        $code = strtoupper($currency);

        abort_unless(Currency::where('code', $code)->where('is_active', true)->exists(), 404);

        $request->session()->put('currency', $code);

        return back();
    }
}

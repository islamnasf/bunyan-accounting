<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function __invoke(Request $request, string $locale)
    {
        if (in_array($locale, ['ar', 'en'], true)) {
            $request->session()->put('locale', $locale);
            app()->setLocale($locale);
        }

        return redirect()->back(fallback: route('dashboard'));
    }
}

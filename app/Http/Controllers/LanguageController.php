<?php

namespace App\Http\Controllers;

use Astrotomic\Translatable\Locales;
use Illuminate\Http\RedirectResponse;

class LanguageController extends Controller
{
    public function update(string $locale, Locales $locales): RedirectResponse
    {
        if ($locales->has($locale)) {
            session(['locale' => $locale]);
        }

        return back();
    }
}

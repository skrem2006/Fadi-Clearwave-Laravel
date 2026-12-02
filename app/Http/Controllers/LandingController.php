<?php

namespace App\Http\Controllers;

use App\Models\PageContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $locale = app()->getLocale();
        $column = $locale === 'ar' ? 'value_ar' : 'value_en';
        $contents = PageContent::pluck($column, 'content_key');

        return view('landing', compact('contents', 'locale'));
    }

    public function changeLanguage(string $locale): RedirectResponse
    {
        if (in_array($locale, ['ar', 'en'], true)) {
            session(['locale' => $locale]);
        }

        return back();
    }
}

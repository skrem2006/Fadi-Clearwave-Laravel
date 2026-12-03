<?php

namespace App\Http\Controllers;

use App\Models\PageContent;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $locale = app()->getLocale();
        $contents = PageContent::withTranslation()
            ->get()
            ->pluck('value', 'content_key');

        return view('landing', compact('contents', 'locale'));
    }
}

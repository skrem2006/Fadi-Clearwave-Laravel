<?php

use App\Models\PageContent;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $locale = session('locale', 'en');
    App::setLocale($locale);

    $column = $locale === 'ar' ? 'value_ar' : 'value_en';
    $contents = PageContent::pluck($column, 'content_key');

    return view('landing', compact('contents', 'locale'));
});

Route::get('/language/{locale}', function (string $locale) {
    if (in_array($locale, ['ar', 'en'])) {
        session(['locale' => $locale]);
    }

    return redirect('/');
})->name('language');

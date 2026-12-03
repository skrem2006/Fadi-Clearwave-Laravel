<?php

namespace App\Http\Middleware;

use Astrotomic\Translatable\Locales;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function __construct(private Locales $locales) {}

    public function handle(Request $request, Closure $next): Response
    {
        $locale = session('locale', config('app.locale'));

        if ($this->locales->has($locale)) {
            App::setLocale($locale);
        }

        return $next($request);
    }
}

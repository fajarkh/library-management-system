<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Set the locale from the visitor's session.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('locale', config('app.locale'));

        abort_unless(is_string($locale) && in_array($locale, ['en', 'id'], true), 400, 'Unsupported language.');

        App::setLocale($locale);

        return $next($request);
    }
}

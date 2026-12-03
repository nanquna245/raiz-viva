<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public const LOCALES = ['pt', 'fr', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->route('locale');

        if (! in_array($locale, self::LOCALES, true)) {
            abort(404);
        }

        App::setLocale($locale);

        // route('home') passa a usar automaticamente a língua atual
        URL::defaults(['locale' => $locale]);

        // os controladores não precisam de receber {locale}
        $request->route()->forgetParameter('locale');

        return $next($request);
    }
}
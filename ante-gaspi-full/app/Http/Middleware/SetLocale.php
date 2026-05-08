<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        // Priorité : session > préférence utilisateur > config
        if (session()->has('locale')) {
            app()->setLocale(session('locale'));
        } elseif ($request->user()?->preferred_locale) {
            app()->setLocale($request->user()->preferred_locale);
        }
        return $next($request);
    }
}

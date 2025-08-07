<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ThemeMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $theme = $request->session()->get(config('theme.session_key'), config('theme.default'));
        if ($request->has('theme')) {
            $theme = in_array($request->input('theme'), ['light', 'dark']) ? $request->input('theme') : $theme;
            $request->session()->put(config('theme.session_key'), $theme);
        }
        view()->share('theme', $theme);
        
        return $next($request);
    }
}

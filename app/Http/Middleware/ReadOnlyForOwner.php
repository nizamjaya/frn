<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ReadOnlyForOwner
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && $request->user()->hasRole('owner')) {
            // Allow GET, HEAD, OPTIONS
            if (in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'])) {
                return $next($request);
            }

            // Exception: Allow Logout
            if ($request->routeIs('logout')) {
                return $next($request);
            }

            // Block everything else (POST, PUT, PATCH, DELETE)
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['message' => 'Owner account is Read-Only.'], 403);
            }

            return back()->with('error', 'Akses Ditolak: Akun Owner hanya memiliki akses Read-Only (Lihat Saja).');
        }

        return $next($request);
    }
}

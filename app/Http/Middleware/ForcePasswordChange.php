<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForcePasswordChange
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user && ($user->must_change_password ?? false)) {
            // Allow account/password routes and logout
            if (! $request->routeIs('account.index') &&
                ! $request->routeIs('account.password') &&
                ! $request->routeIs('logout')) {
                return redirect()->route('account.index')->with('error', __('الرجاء تغيير كلمة المرور أولاً'));
            }
        }

        return $next($request);
    }
}

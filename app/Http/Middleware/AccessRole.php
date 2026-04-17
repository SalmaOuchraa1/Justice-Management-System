<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AccessRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if(Auth::check()){
            $user = auth()->user()->fresh();
            if (in_array($user->role , $roles)) {
                return $next($request);
            }
        }
        return redirect()->route('detenus.index')->with('error', 'عذراً، لا تملك الصلاحية للقيام بهذا الإجراء.');
    }
}

<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;
        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::guard($guard)->user();
                return match ($user->role ?? '') {
                    'admin' => redirect()->route('admin.dashboard'),
                    'engineer' => redirect()->route('staff.dashboard'),
                    'dealer' => redirect()->route('dealer.dashboard'),
                    default => redirect()->route('dashboard'),
                };
            }
        }
        return $next($request);
    }
}

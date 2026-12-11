<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class RoleMiddleware {
    public function handle(Request $request, Closure $next, ...$roles) {
        $allowed = [];
        foreach ($roles as $r) { foreach (explode(',', $r) as $part) { $allowed[] = trim($part); } }
        $allowed = array_filter($allowed);
        if (!Auth::check()) {
            $primary = $allowed[0] ?? '';
            if (in_array($primary, ['admin'], true)) return redirect()->route('admin.login')->with('error', 'Please sign in to the admin portal.');
            if (in_array($primary, ['engineer', 'dealer'], true)) return redirect()->route('staff.login')->with('error', 'Please sign in to the staff portal.');
            return redirect()->route('login')->with('error', 'Please log in to continue.');
        }
        $userRole = Auth::user()->role ?? '';
        if (!empty($allowed) && !in_array($userRole, $allowed, true)) abort(403, 'You do not have permission to access this area.');
        return $next($request);
    }
}

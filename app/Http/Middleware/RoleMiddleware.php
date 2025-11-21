<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle the incoming request and check role access.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $roles  Comma-separated list of allowed roles
     * @return mixed
     */
    public function handle(Request $request, Closure $next, $roles)
    {
        // Jika belum login, arahkan ke login
        if (! Auth::check()) {
           return redirect()->route('login');
        }

        // Ambil title role user saat ini
        $userRole = Auth::user()->role->title;
        foreach (explode('|', $roles) as $role) {
            if ($userRole === strtolower($role)) {
                return $next($request);
            }
        }
        // Jika role tak dikenali
        abort(403,'Tidak diKenali');
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureSuperAdmin
{
    /**
     * auth:admin alone isn't enough: judges (role_id 3) sign in through the same guard.
     */
    public function handle(Request $request, Closure $next)
    {
        abort_unless((int) optional(Auth::guard('admin')->user())->role_id === 1, 403);

        return $next($request);
    }
}

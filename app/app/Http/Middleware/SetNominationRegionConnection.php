<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class SetNominationRegionConnection
{
    /**
     * Public counterpart of SetAdminRegionConnection: the region comes from
     * the URL rather than the session, so wizard links are shareable and two
     * tabs on different regions can't cross-write.
     */
    public function handle(Request $request, Closure $next)
    {
        $region = collect(config('regions', []))->firstWhere('key', $request->route('region'));

        abort_if(!$region, 404);

        Config::set('database.default', $region['connection'] ?? config('database.default'));
        $request->attributes->set('resolved_region', $region);

        return $next($request);
    }
}

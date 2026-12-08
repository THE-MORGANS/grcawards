<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class SetAdminRegionConnection
{
    /**
     * Resolves a {region} route segment against config('regions') and
     * switches Eloquent's default database connection for the rest of this
     * request. This is what lets CategoryController, SectorController,
     * AwardController, AwardProgramsController (and anything else that
     * manages one award program's data) stay completely unaware of
     * regions — their existing bare `Category::where(...)` etc. calls
     * transparently hit whichever region's database the URL asked for.
     *
     * Deliberately does NOT touch auth — admin accounts live on the
     * default/shared connection regardless of which region they're
     * managing, so this must run AFTER auth:admin in the middleware
     * stack, never before, or login itself would break for any
     * non-default region.
     *
     * Safe to mutate config('database.default') here: each HTTP request
     * in this app's deployment model (classic PHP-FPM / `artisan serve`,
     * not Octane) is a fresh bootstrap, so there is nothing to reset
     * afterwards — the next request re-reads config from scratch.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $regionKey = $request->route('region');

        $region = collect(config('regions', []))->firstWhere('key', $regionKey);

        if (!$region) {
            abort(404, "Unknown region '{$regionKey}'.");
        }

        Config::set('database.default', $region['connection'] ?? config('database.default'));

        // Available to controllers/views without re-resolving the lookup.
        $request->attributes->set('resolved_region', $region);

        return $next($request);
    }
}

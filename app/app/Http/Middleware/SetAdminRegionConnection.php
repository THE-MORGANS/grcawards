<?php

namespace App\Http\Middleware;

use App\Models\AwardProgram;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Vinkla\Hashids\Facades\Hashids;

class SetAdminRegionConnection
{
    /**
     * Resolves the admin's currently-selected region (session('admin_region'),
     * set by AdminRegionController::switch — see routes/web.php's
     * 'admin.region.switch' route and the region-switcher control in the
     * admin layout) against config('regions'), and switches Eloquent's
     * default database connection for the rest of this request. This is
     * what lets CategoryController, SectorController, AwardController,
     * AwardProgramsController (and anything else that manages one award
     * program's data) stay completely unaware of regions — their existing
     * bare `Category::where(...)` etc. calls transparently hit whichever
     * region's database the admin currently has selected.
     *
     * Deliberately session-based rather than a {region} URL segment: this
     * app already has a precedent for region selection via
     * VoteSummaryController's `?region=` query param, and award_program
     * hashids were never meaningfully shareable across regions anyway
     * (an id from one region's database means nothing on another), so a
     * URL segment would have added a lot of route/view churn (every
     * `route('admin.*', $award_program)` call site across every admin
     * Blade view) for little real benefit. Session-based switching keeps
     * every existing route signature and view link completely unchanged.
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
        $regionKey = session('admin_region', 'africa');

        $region = collect(config('regions', []))->firstWhere('key', $regionKey)
            ?? collect(config('regions', []))->firstWhere('key', 'africa');

        if ($region) {
            Config::set('database.default', $region['connection'] ?? config('database.default'));
        }

        // Available to controllers/views without re-resolving the lookup.
        $request->attributes->set('resolved_region', $region);

        // More than one program can be active, so admin pages must show the
        // one being viewed rather than AppServiceProvider's first active one.
        if ($hashid = $request->route('award_program')) {
            view()->share('currentYear', AwardProgram::whereKey(Hashids::connection('awardProgram')->decode($hashid))->first());
        }

        return $next($request);
    }
}

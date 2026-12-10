<?php

namespace App\Http\Middleware;

use App\Models\AwardProgram;
use App\Services\CycleWindows;
use Closure;
use Illuminate\Http\Request;
use Vinkla\Hashids\Facades\Hashids;

class EnsureCycleOpen
{
    /**
     * Blocks a phase (nominations, judging or voting) outside its program's
     * dates. Must run after the middleware that selects the region.
     */
    public function handle(Request $request, Closure $next, string $phase)
    {
        $hashid = $request->route('award_program');

        $program = $hashid
            ? AwardProgram::whereKey(Hashids::connection('awardProgram')->decode($hashid))->first()
            : CycleWindows::program();

        if ($program && $program->isOpen($phase)) {
            return $next($request);
        }

        if ($phase === 'judging') {
            return redirect()->route('award.program', $hashid)->with('danger', $program
                ? $program->phaseMessage('judging')
                : 'This award program could not be found.');
        }

        // The page itself explains that the phase is closed.
        return $phase === 'nominations'
            ? redirect()->route('nominate.submission', $request->route()->parameters())
            : redirect()->route('vote.region', $request->route('region'));
    }
}

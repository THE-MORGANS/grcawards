<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class JudgeVotingClosed
{
    /**
     * Permanently closes the scoring screens used before 2027. Results and
     * judge-management pages stay open. Judging from 2027 uses the cycle_open
     * middleware instead.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Judges can't open the judge-management page.
        $destination = (int) optional(auth('admin')->user())->role_id === 1 ? 'admin.get_judges' : 'award.program';

        return redirect()
            ->route($destination, $request->route('award_program'))
            ->with('danger', 'Judging has closed for this edition. Thank you to all our judges — winners will be announced at the Gala.');
    }
}

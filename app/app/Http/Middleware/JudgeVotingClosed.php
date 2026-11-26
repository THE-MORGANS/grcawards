<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class JudgeVotingClosed
{
    /**
     * Blocks judges from viewing the vote-casting UI or submitting award
     * votes now that judging has closed for this edition, mirroring the
     * public VotingClosed middleware. Deliberately NOT applied to
     * results-viewing routes (votes-results*, *results) or judge/category
     * admin-management routes — only the actual voting screens and their
     * submit endpoints are blocked here.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        return redirect()
            ->route('admin.get_judges', $request->route('award_program'))
            ->with('danger', 'Judging has closed for this edition. Thank you to all our judges — winners will be announced at the Gala.');
    }
}

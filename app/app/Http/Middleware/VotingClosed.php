<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VotingClosed
{
    /**
     * Permanently closes the 2026 edition's voter registration and login.
     * Voting from 2027 uses the cycle_open middleware instead.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        return redirect()
            ->route('show_login_form')
            ->with('danger', 'Voting has closed for this edition. Thank you to everyone who took part — winners will be announced at the Gala.');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminRegionController extends Controller
{
    /**
     * Switches the admin's currently-selected region (session('admin_region'),
     * read by SetAdminRegionConnection middleware on every subsequent
     * request) and sends them back to wherever they switched from — or the
     * award-programs listing if there's no sensible referrer.
     */
    public function switch(Request $request, string $region)
    {
        $valid = collect(config('regions', []))->pluck('key')->contains($region);

        if ($valid) {
            $request->session()->put('admin_region', $region);
        }

        return redirect($request->headers->get('referer') ?: route('award.programs'));
    }
}

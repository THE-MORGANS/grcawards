<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminRegionController extends Controller
{
    /**
     * Switches the admin's currently-selected region (session('admin_region'),
     * read by SetAdminRegionConnection middleware on every subsequent
     * request) and sends them to that region's programme list. Not back to the
     * page they were on: programme ids repeat across regions, so it would open
     * a different programme, or a 404.
     */
    public function switch(Request $request, string $region)
    {
        $valid = collect(config('regions', []))->pluck('key')->contains($region);

        if ($valid) {
            $request->session()->put('admin_region', $region);
        }

        return redirect()->route('award.programs');
    }
}

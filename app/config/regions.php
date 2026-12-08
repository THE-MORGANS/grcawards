<?php

// Single source of truth for which regional editions exist, and which
// database connection each one lives on. 'connection' => null means the
// default connection (config/database.php's 'mysql', i.e. Africa).
//
// Adding a region: add its connection block to config/database.php, add it
// here, then run `php artisan regions:migrate` to build its schema.
//
// Used by:
// - LandingPageController (public fan-out pages: All Winners, Top 3
//   Finalists) to loop over every region instead of a hardcoded list.
// - SetAdminRegionConnection middleware (resolves a {region} route segment
//   to a connection and switches Eloquent's default connection for the
//   request, so admin controllers need no per-method connection code).
// - The public nomination wizard (same {region}-segment + middleware
//   pattern as admin).

return [
    [
        'key' => 'africa',
        'label' => 'Africa',
        'connection' => null,
    ],
    [
        'key' => 'europe',
        'label' => 'Europe',
        'connection' => 'grcawards_uk',
    ],
    [
        'key' => 'middle_east_apac',
        'label' => 'Middle East & Asia-Pacific',
        'connection' => 'grcawards_me_apac',
    ],
    [
        'key' => 'americas',
        'label' => 'Americas',
        'connection' => 'grcawards_americas',
    ],
];

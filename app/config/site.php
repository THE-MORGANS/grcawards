<?php

return [
    // The founder must approve the biography and message before this page is public.
    'founder_page_published' => env('FOUNDER_PAGE_PUBLISHED', false),

    // The edition shown as current on the winners and finalists pages. Change
    // it only once that edition's results are final.
    'results_year' => env('RESULTS_YEAR', 2026),
];

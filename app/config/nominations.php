<?php

return [
    // Off until moderation and third-party consent are live and the 2027 cycle opens.
    'open' => env('NOMINATIONS_OPEN', false),

    // Private disk: nomination evidence is confidential and must never get a public URL.
    'documents_disk' => 'local',
];

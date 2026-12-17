<?php

// Keyed by route name, read by partials/voter/head. Pages not listed keep their own title.
// Regional pages set theirs in SiteContentController.
return [
    'default_description' => 'The GRC & Financial Crime Prevention Global Awards & Summit recognises excellence in governance, risk, compliance and financial crime prevention across Africa, Europe, Middle East & Asia-Pacific, and the Americas.',

    'pages' => [
        'landing.index' => ['title' => 'GRC & Financial Crime Prevention Global Awards & Summit 2027'],
        'award.categories' => [
            'title' => 'Global GRC, Compliance, Risk & Financial Crime Award Categories',
            'description' => 'Explore 30 awards across eight categories, recognising excellence in GRC, financial crime prevention, leadership, technology, innovation and institutional integrity.',
        ],
        'nominate.region' => [
            'title' => 'Nominate for the Global GRC & Financial Crime Prevention Awards',
            'description' => 'Nominate an individual, team, organisation or institution for the GRC & Financial Crime Prevention Global Awards. Self-nominations and third-party nominations are welcome.',
        ],
        'judging_process' => [
            'title' => 'Independent GRC & Financial Crime Awards Judging Panel',
            'description' => 'How nominations are screened, scored and ratified, and the independent panel of judges behind the GRC & Financial Crime Prevention Global Awards.',
        ],
        'show_sponsors' => [
            'title' => 'Global GRC & Financial Crime Awards Sponsorship Opportunities',
            'description' => 'Global and regional sponsorship and partnership opportunities with the GRC & Financial Crime Prevention Global Awards & Summit.',
        ],
        'summit.exhibition' => [
            'title' => 'GRC, RegTech & Financial Crime Prevention Exhibition',
            'description' => 'Showcase governance, risk, compliance and financial crime prevention solutions to decision-makers at the Global Summit & Exhibition.',
        ],
        'about_the_award' => ['description' => 'The vision, mission, values and global impact of the GRC & Financial Crime Prevention Global Awards & Summit.'],
        'about.history' => ['description' => 'How the GRC & Financial Crime Prevention Awards grew from Lagos, Nigeria into a global platform with four regional editions.'],
        'regions.index' => ['description' => 'Four regional editions of the GRC & Financial Crime Prevention Awards: Africa, Europe, Middle East & Asia-Pacific, and the Americas.'],
        'award.guidelines' => ['description' => 'Who can be nominated, what to submit, and the integrity rules for the GRC & Financial Crime Prevention Global Awards.'],
        'show_all_winners' => ['description' => 'Every individual, organisation and institution recognised in the history of the GRC & Financial Crime Prevention Awards.'],
        'show_faqs' => ['description' => 'Answers to common questions about nominations, judging, voting, regions and sponsorship.'],
        'show_pictures_categories' => ['description' => 'Photographs from past editions of the GRC & Financial Crime Prevention Awards & Summit, including Nairobi 2026.'],
        'show_press' => ['description' => 'Press coverage and photo galleries from the GRC & Financial Crime Prevention Awards & Summit.'],
    ],
];

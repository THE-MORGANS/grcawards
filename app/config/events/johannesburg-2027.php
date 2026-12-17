<?php

use App\Services\UpcomingEvents;

// Content for the Johannesburg 2027 conference pages. Text comes from the
// organiser's second version of 25 November 2026. Still to be decided, so left
// off the site: venue, hotel block, prices, day rate, workshop day, recording
// and CPD. Don't add a speakers page until at least six are confirmed.
return [
    'name' => 'GRC, Financial Crime Prevention & Cyber Security Conference, Johannesburg 2027',
    'theme' => 'From Policy to Proof',
    'email' => 'events@grcfincrimeawards.com',
    'label' => 'Johannesburg 2027',
    'date' => '2027-07-27',
    'ends' => '2027-07-28',
    'when' => '27–28 July 2027',
    'where' => 'Sandton, Johannesburg',
    'format' => 'Two-day, in-person working conference',
    'views' => 'contents.voter.johannesburg_2027',
    'end_title' => '27–28 July 2027, Sandton, Johannesburg',
    'end_text' => 'GRC, Financial Crime Prevention & Cyber Security Conference. THE MORGANS, in association with the IGRCFP.',
    'actions' => ['register' => 'Register', 'partner' => 'Partner with us'],

    // Page key => [menu label, browser title, description]. The key is the last part of the address.
    'pages' => [
        'home' => ['Overview', 'From Policy to Proof | GRC, Financial Crime & Cyber Security Conference, Johannesburg 2027', 'Implementation, enforcement and credible results in financial crime and cyber security. Sandton, 27–28 July 2027.'],
        'programme' => ['Programme', 'Programme | Johannesburg 2027', 'Seven themes across two days: government implementation, enforcement, cyber resilience, convergence, and what counts as a credible result.'],
        'register' => ['Register', 'Register | Johannesburg 2027', 'Two days in Sandton, 27–28 July 2027. Letters of invitation issued for visa applications.'],
        'partner' => ['Partner', 'Partner with us | Johannesburg 2027', 'Reach the compliance officers, MLROs, CISOs and supervisors who select and defend financial crime and cyber security systems.'],
        'travel' => ['Visas and travel', 'Visas and Travel | Johannesburg 2027', 'Visas, invitation letters, airport transfers and what to pack for the Johannesburg 2027 conference in Sandton.'],
        'faqs' => ['FAQs', 'FAQs | Johannesburg 2027', 'Answers to common questions about the Johannesburg 2027 conference.'],
        'contact' => ['Contact', 'Contact | Johannesburg 2027', 'Contact the organisers about registration, proposing a session, partnership or visas for Johannesburg 2027.'],
    ],

    'themes' => [
        'From action plan to operating model' => 'What was built to close the FATF action plan, what has been sustained since the exit, and what quietly fell away once the deadline passed.',
        'Government implementation: making national strategy land' => 'The distance between a national strategy and an operating reality. Inter-agency coordination, mandates that overlap, capability that was funded for a deadline, and what happens to all of it in the next budget cycle.',
        'Enforcement that bites' => 'From guidance to consequence. What supervisors do when a finding repeats, what a credible sanction looks like, and whether the enforcement record changes anybody’s behaviour.',
        'Cyber: two years of the Joint Standard' => 'Joint Standard 2 of 2024 commenced in June 2025 and institutions had twelve months to comply. Who did, who was examined, what the common failures were, and what the authorities have done about them.',
        'Where cyber and financial crime converge' => 'Ransomware payments and sanctions exposure. Fraud at machine speed. Data breaches as the first step in a laundering chain. Two functions that still report separately and increasingly face the same incident.',
        'Proving it: what a credible result looks like' => 'Effectiveness is easy to assert and hard to evidence. What supervisors, assessors and boards actually accept as proof, which metrics survive scrutiny, and how you demonstrate the value of something that did not happen.',
        'The cross-sector perimeter, and the technology question' => 'Law firms, estate agents, dealers in high-value goods, and trust and company service providers: the sectors that acquired obligations faster than capability. Plus an honest session on AI and agentic tooling in financial crime detection and cyber defence: where it demonstrably works, and where it has created new control failures.',
    ],

    'forms' => [
        'registration' => [
            'page' => 'register',
            'submit' => 'Send registration request',
            'thanks' => 'Thank you. We have received your registration request. Your place is not confirmed yet: we will email you the rates and how to complete your booking.',
            'fields' => UpcomingEvents::PERSON + [
                'ticket' => ['Type of registration', 'select', true, ['One delegate', 'Group of five or more', 'Public sector or regulator']],
                'delegates' => ['Number of delegates', 'number', true, 'Groups need at least five.'],
                'invitation' => ['Do you need a letter of invitation for a visa?', 'select', true, ['No', 'Yes']],
                'requirements' => ['Dietary and accessibility requirements', 'textarea', false],
            ],
        ],
        'partnership' => [
            'page' => 'partner',
            'submit' => 'Request the partnership pack',
            'thanks' => 'Thank you. We have received your request and will send the partnership pack by email.',
            'fields' => UpcomingEvents::PERSON + [
                'area' => ['What interests you most?', 'select', false, ['Headline sponsorship', 'Track sponsorship', 'Exhibition space', 'Hosting a workshop', 'Delegate materials', 'Networking reception']],
                'message' => ['Anything else we should know?', 'textarea', false],
            ],
        ],
        'contact' => [
            'page' => 'contact',
            'submit' => 'Send message',
            'thanks' => 'Thank you. We have received your message and will reply by email.',
            'fields' => UpcomingEvents::PERSON + [
                'about' => ['Enquiry type', 'select', true, ['Registration', 'Proposing a session', 'Partnership', 'Visas and invitation letters', 'Media', 'Something else']],
                'message' => ['Message', 'textarea', true, 'Proposing a session? Tell us what you would say and why it has not been said already.'],
            ],
        ],
    ],
];

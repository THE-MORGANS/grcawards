<?php

use App\Services\UpcomingEvents;

// Content for the Malawi 2027 conference pages (/malawi-2027). Text comes from the
// organiser's "Website Content Master". Don't name a speaker or the venue here
// until it is confirmed in writing.
$tickets = [
    ['Launch offer', 'MWK 100,000', 'First 50 fully paid registrations only'],
    ['Early-bird delegate', 'MWK 150,000', 'Available until the published early-bird deadline'],
    ['Standard delegate', 'MWK 200,000', 'Applies after the early-bird period'],
    ['Late or on-site registration', 'MWK 250,000', 'Subject to remaining capacity'],
    ['Group booking', 'MWK 135,000 per person', 'Minimum of five delegates booked and paid together'],
    ['Public sector, NGO and professional body', 'MWK 120,000', 'Eligibility verification may be required'],
    ['Student and recent graduate', 'MWK 50,000', 'Limited allocation; valid evidence required'],
    ['International delegate', 'US$150', 'For delegates paying outside Malawi'],
    ['VIP delegate', 'MWK 350,000 or US$250', 'Priority seating and designated VIP benefits'],
];

$partnerships = [
    'Lead conference partner' => 'Top-level association with the conference and extensive agreed visibility.',
    'Governance and leadership partner' => 'Alignment with ethical leadership, accountability and institutional trust.',
    'Enterprise risk and resilience partner' => 'Alignment with risk intelligence, continuity, insurance and organisational resilience.',
    'Responsible AI and technology partner' => 'Alignment with AI governance, cybersecurity, privacy, data and digital trust.',
    'Sustainability and climate resilience partner' => 'Alignment with ESG, climate risk and responsible development.',
    'Compliance and ethics partner' => 'Alignment with regulatory compliance, culture, professional standards and responsible growth.',
    'Financial integrity partner' => 'Alignment with fraud prevention, anti-corruption, AML/CFT and financial transparency.',
    'Session partner' => 'Association with an agreed plenary or specialist discussion.',
    'Networking and hospitality partner' => 'Support for delegate refreshments, lunch or networking activity.',
    'Knowledge and media partner' => 'Support for research, publications, coverage or professional content.',
];

return [
    'name' => 'GRC & Financial Crime Prevention Conference Malawi 2027',
    'theme' => 'Integrity Without Borders',
    'email' => 'events@grcfincrimeawards.com',
    'label' => 'Malawi 2027',
    'date' => '2027-08-20',
    'when' => '20 August 2027',
    'where' => 'Lilongwe, Malawi',
    'format' => 'One-day, in-person conference and exhibition',
    'views' => 'contents.voter.malawi',
    'end_title' => 'Friday, 20 August 2027, Lilongwe',
    'end_text' => 'GRC & Financial Crime Prevention Conference Malawi 2027, an initiative of THE MORGANS.',
    'actions' => ['attend' => 'Book your pass', 'sponsor' => 'Become a sponsor', 'exhibit' => 'Exhibit'],

    // Page key => [menu label, browser title, description]. The key is the last part of the address.
    'pages' => [
        'home' => ['Overview', 'GRC & Financial Crime Prevention Conference Malawi 2027 | Lilongwe', 'Join leaders, regulators and practitioners in Lilongwe on 20 August 2027 for a cross-sector conference on governance, enterprise risk, compliance, responsible AI, resilience and financial integrity.'],
        'about' => ['About', 'About the Malawi 2027 Conference', 'The purpose, theme and expected outcomes of the GRC & Financial Crime Prevention Conference Malawi 2027, and why it is being held in Lilongwe.'],
        'programme' => ['Programme', 'Programme | Malawi 2027 Conference', 'The provisional agenda and seven plenary themes for the one-day conference in Lilongwe on 20 August 2027.'],
        'speakers' => ['Speakers', 'Speakers | Malawi 2027 Conference', 'Who will speak at the Malawi 2027 conference, how speakers are chosen, and how to hear about announcements.'],
        'attend' => ['Attend', 'Tickets and Registration | Malawi 2027 Conference', 'Ticket options, what a delegate pass includes, and how to book a place at the Malawi 2027 conference in Lilongwe.'],
        'sponsor' => ['Sponsor', 'Sponsorship | Malawi 2027 Conference', 'Partnership opportunities at the GRC & Financial Crime Prevention Conference Malawi 2027.'],
        'exhibit' => ['Exhibit', 'Exhibition | Malawi 2027 Conference', 'Show your services, technology, research or training to delegates at the Malawi 2027 conference exhibition.'],
        'travel' => ['Travel', 'Travel and Venue | Malawi 2027 Conference', 'Venue, accommodation, visa and invitation letter guidance for the Malawi 2027 conference in Lilongwe.'],
        'faqs' => ['FAQs', 'FAQs | Malawi 2027 Conference', 'Answers to common questions about tickets, speaking, sponsorship and attendance at the Malawi 2027 conference.'],
        'contact' => ['Contact', 'Contact and Media | Malawi 2027 Conference', 'Contact the organising committee about registration, sponsorship, exhibition, speaking or media accreditation.'],
    ],

    'agenda' => [
        ['08:00–09:00', 'Registration, refreshments and exhibition networking'],
        ['09:00–09:20', 'Opening ceremony and welcome addresses'],
        ['09:20–09:50', 'Principal keynote: Building resilient institutions and trusted markets'],
        ['09:50–10:40', 'Plenary 1: Governance and leadership under pressure'],
        ['10:40–11:05', 'Refreshment and exhibition break'],
        ['11:05–11:55', 'Plenary 2: Enterprise risk in an uncertain world'],
        ['11:55–12:45', 'Plenary 3: Responsible AI, cybersecurity and digital governance'],
        ['12:45–13:40', 'Lunch and exhibition networking'],
        ['13:40–14:30', 'Plenary 4: Compliance beyond the financial sector'],
        ['14:30–15:20', 'Plenary 5: Procurement, infrastructure and public accountability'],
        ['15:20–15:40', 'Refreshment break'],
        ['15:40–16:30', 'Plenary 6: Sustainability, climate risk and responsible growth'],
        ['16:30–17:15', 'Plenary 7: Financial integrity and cross-border cooperation'],
        ['17:15–17:30', 'Conference statement, closing remarks and next steps'],
    ],

    'tickets' => $tickets,
    'partnerships' => $partnerships,

    'forms' => [
        'registration' => [
            'page' => 'attend',
            'submit' => 'Send booking request',
            'thanks' => 'Thank you. We have received your booking request. Your place is not confirmed until payment has cleared and we have sent you an official confirmation.',
            'fields' => UpcomingEvents::PERSON + [
                'badge_name' => ['Preferred badge name', 'text', false, 'If different from your full name.'],
                'ticket' => ['Ticket category', 'select', true, array_map(fn ($t) => "{$t[0]} ({$t[1]})", $tickets)],
                'delegates' => ['Number of delegates', 'number', true, 'Group bookings need at least five.'],
                'requirements' => ['Dietary and accessibility requirements', 'textarea', false],
                'invoice' => ['Invoice details', 'textarea', false, 'The name and address to put on the invoice, if you need one. Please don’t enter card details.'],
            ],
        ],
        'sponsorship' => [
            'page' => 'sponsor',
            'submit' => 'Send sponsorship enquiry',
            'thanks' => 'Thank you. We have received your sponsorship enquiry and will reply by email.',
            'fields' => UpcomingEvents::PERSON + [
                'request' => ['What would you like?', 'select', true, ['The sponsorship prospectus', 'To discuss a custom package']],
                'area' => ['Preferred partnership area', 'select', false, array_keys($partnerships)],
                'budget' => ['Indicative budget range', 'text', false],
                'needs' => ['Number of delegates or exhibition requirement', 'text', false],
                'outcomes' => ['Desired outcomes', 'textarea', false],
                'message' => ['Additional comments', 'textarea', false],
            ],
        ],
        'exhibition' => [
            'page' => 'exhibit',
            'submit' => 'Send exhibition enquiry',
            'thanks' => 'Thank you. We have received your exhibition enquiry and will reply by email.',
            'fields' => UpcomingEvents::PERSON + [
                'request' => ['What would you like?', 'select', true, ['To book an exhibition space', 'The exhibitor pack']],
                'showcase' => ['What would you like to show?', 'textarea', true],
                'message' => ['Additional comments', 'textarea', false],
            ],
        ],
        'contact' => [
            'page' => 'contact',
            'submit' => 'Send message',
            'thanks' => 'Thank you. We have received your message and will reply by email.',
            'fields' => UpcomingEvents::PERSON + [
                'about' => ['Enquiry type', 'select', true, ['Registration', 'Sponsorship', 'Exhibition', 'Speaking', 'Speaker announcements', 'Media accreditation', 'Media kit', 'Something else']],
                'message' => ['Message', 'textarea', true],
            ],
        ],
    ],
];

<?php

use App\Services\UpcomingEvents;

// Content for the East African CEO Business Forum pages. Text comes from the
// organiser's website copy. Still to be confirmed: date, venue, prices, stand
// sizes, membership fees and the awards rules. When the date is known, set
// 'date' and 'ends', then update 'when', 'end_text' and the overview page.
return [
    'name' => 'East African CEO Business Forum, Exhibition & Awards',
    'theme' => 'Connecting markets and building resilient businesses',
    'email' => 'events@grcfincrimeawards.com',
    'label' => 'East African CEO Forum',
    'date' => null, // Listed last until there is a date.
    'ends' => '2027-12-31',
    'when' => '2027, date to be announced',
    'where' => 'Nairobi, Kenya',
    'format' => 'Full-day business forum, exhibition and awards',
    'views' => 'contents.voter.east_african_ceo_forum',
    'end_title' => 'Be part of the founding edition',
    'end_text' => 'East African CEO Business Forum, Exhibition & Awards. Nairobi, 2027. An initiative by THE MORGANS Consortium.',
    'actions' => ['register' => 'Register your interest', 'exhibition' => 'Exhibit with us', 'partner' => 'Partner with us'],

    // Page key => [menu label, browser title, description]. The key is the last part of the address.
    'pages' => [
        'home' => ['Overview', 'East African CEO Business Forum, Exhibition & Awards | Nairobi 2027', 'Connect with business leaders, explore new markets and showcase your organisation. Inaugural edition planned for Nairobi in 2027.'],
        'programme' => ['Programme', 'Programme | East African CEO Business Forum', 'Provisional schedule and discussion topics: trade, investment, leadership, technology, resilience and skills.'],
        'exhibition' => ['Exhibition', 'Exhibition | East African CEO Business Forum', 'Present your products and services to business leaders, investors and partners in Nairobi in 2027.'],
        'awards' => ['Awards', 'CEO & Business Awards | East African CEO Business Forum', 'Proposed categories, eligibility and judging for the East African CEO & Business Awards.'],
        'membership' => ['Membership', 'Founding Membership | East African CEO Business Forum', 'Join the founding network and help shape a regional business platform for East Africa.'],
        'partner' => ['Partner', 'Sponsorship and Partnerships | East African CEO Business Forum', 'Support executive dialogue, enterprise development and regional commercial connections in East Africa.'],
        'faqs' => ['FAQs', 'FAQs | East African CEO Business Forum', 'Answers to common questions about the East African CEO Business Forum, Exhibition & Awards.'],
        'register' => ['Register interest', 'Register Your Interest | East African CEO Business Forum', 'Tell us how you would like to take part: attend, exhibit, partner, speak, join or follow the awards. It is free.'],
    ],

    'agenda' => [
        ['8:00–9:00 am', 'Registration, breakfast networking and exhibition opens'],
        ['9:00–9:20 am', 'Welcome and opening address'],
        ['9:20–10:00 am', 'Keynote and CEO leadership discussion'],
        ['10:00–11:00 am', 'Panel: Trade, Investment and Regional Business Growth'],
        ['11:00–11:45 am', 'Exhibition visits, demonstrations and networking'],
        ['11:45 am–12:30 pm', 'Panel: Innovation, Productivity and Business Resilience'],
        ['12:30–1:00 pm', 'Business showcases and investment opportunity presentations'],
        ['1:00–2:00 pm', 'Networking lunch and exhibition visits'],
        ['2:00–3:00 pm', 'CEO & Business Awards Ceremony'],
        ['3:00–3:15 pm', 'Closing remarks and group photographs'],
        ['3:15–4:00 pm', 'Final exhibition visits and business meetings'],
    ],

    'awards' => [
        'East African CEO of the Year' => 'Leadership demonstrated through business results, sound governance and organisational development',
        'Business of the Year' => 'Overall business achievement, customer value and responsible management',
        'Entrepreneur of the Year' => 'Enterprise creation, growth and effective execution',
        'Woman Business Leader of the Year' => 'Outstanding leadership and measurable business contribution',
        'Emerging Business Leader of the Year' => 'A rising leader demonstrating achievement, initiative and leadership potential',
        'SME of the Year' => 'Business progress, customer impact and sound management within the SME segment',
        'Innovation and Digital Transformation Award' => 'Innovation or technology adoption producing measurable improvements',
        'Cross-Border Trade and Regional Expansion Award' => 'Achievement in developing business across regional markets',
        'Investment and Enterprise Development Award' => 'Investment or enterprise support producing demonstrable business outcomes',
        'Responsible Business and Sustainability Award' => 'Measurable environmental or social outcomes supported by responsible business practices',
        'People and Skills Development Award' => 'Effective workforce development, talent investment and skills programmes',
        'Lifetime Achievement in Business' => 'A sustained contribution to enterprise, leadership and the wider business community',
    ],

    'forms' => [
        'interest' => [
            'page' => 'register',
            'submit' => 'Submit expression of interest',
            'thanks' => 'Thank you for your interest in the East African CEO Business Forum, Exhibition & Awards. We have received your submission. The organising team will contact you with information relevant to your selected interests as arrangements progress.',
            'fields' => array_merge(UpcomingEvents::PERSON, [
                'email' => ['Business email', 'email', true],
                'phone' => ['Telephone number', 'tel', false, 'Include the country code.'],
                'sector' => ['Industry or sector', 'text', true],
                'organisation_site' => ['Organisation website', 'text', false],
                // Buttons on the other pages tick one of these through ?for=, so keep the wording the same there.
                'interests' => ['How would you like to participate?', 'checks', true, [
                    'Attend as a delegate',
                    'Join the founding membership network',
                    'Exhibit',
                    'Sponsor or partner',
                    'Speak or contribute',
                    'Receive award nomination updates',
                    'Express interest in judging',
                    'Become a media or institutional partner',
                ]],
                'message' => ['What would you like to achieve through the Forum?', 'textarea', false, 'Offering to speak? Add your proposed topic and a short biography.'],
            ]),
        ],
    ],
];

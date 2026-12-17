<?php

use App\Services\UpcomingEvents;

// Content for the 2027 Mid-Year Summit pages. Text comes from the organiser's
// "Website Content Master". Don't publish the joining link, or a speaker's name
// before they have confirmed in writing.
$partnerships = [
    ['Lead Global Partner', 'US$10,000', 'Top-level recognition, approved executive contribution, 20 registrations, premium digital visibility and post-event acknowledgement'],
    ['Platinum Partner', 'US$6,000', 'Major digital visibility, approved panel representation and 12 registrations'],
    ['Gold Partner', 'US$3,500', 'Brand visibility, approved programme participation and 8 registrations'],
    ['Session Partner', 'US$2,500', 'Association with an agreed session, digital branding and 6 registrations'],
    ['Supporting Partner', 'US$1,500', 'Selected visibility, acknowledgement and 4 registrations'],
    ['Knowledge or Media Partner', 'Bespoke', 'Research, editorial, distribution or coverage benefits agreed in writing'],
    ['Technology Partner', 'Bespoke or value in kind', 'Platform, streaming, captioning or technical support with agreed recognition'],
];

return [
    'name' => '2027 Mid-Year GRC & Financial Crime Prevention Summit',
    'theme' => 'Governing Through Disruption',
    'email' => 'events@grcfincrimeawards.com',
    'label' => 'Mid-Year Summit 2027',
    'date' => '2027-06-04',
    'when' => '4 June 2027',
    'where' => 'Online, worldwide',
    'format' => 'Four-hour virtual summit, 12:00–16:00 UK time',
    'views' => 'contents.voter.mid_year_2027',
    'end_title' => 'Friday, 4 June 2027, online',
    'end_text' => '2027 Mid-Year GRC & Financial Crime Prevention Summit, 12:00–16:00 UK time. An initiative of THE MORGANS.',
    'actions' => ['register' => 'Register for the summit', 'partner' => 'Become a partner'],

    // Page key => [menu label, browser title, description]. The key is the last part of the address.
    'pages' => [
        'home' => ['Overview', '2027 Mid-Year GRC & Financial Crime Prevention Summit | Global Virtual Event', 'Join the global virtual Mid-Year GRC & Financial Crime Prevention Summit on 4 June 2027 for practical conversations on governance, enterprise risk, compliance, responsible AI and institutional resilience.'],
        'about' => ['About', 'About the 2027 Mid-Year Summit', 'The purpose, theme and objectives of the 2027 Mid-Year GRC & Financial Crime Prevention Summit, and who organises it.'],
        'programme' => ['Programme', 'Programme | 2027 Mid-Year Summit', 'Session times, summit hours around the world and the questions each session will ask on 4 June 2027.'],
        'speakers' => ['Speakers', 'Speakers | 2027 Mid-Year Summit', 'Who will speak at the 2027 Mid-Year Summit, how speakers are chosen and what is asked of them.'],
        'register' => ['Register', 'Register | 2027 Mid-Year Summit', 'Register for the global virtual summit on 4 June 2027. Advance registration is required.'],
        'partner' => ['Partner', 'Partnership | 2027 Mid-Year Summit', 'Partnership opportunities and benefits at the 2027 Mid-Year GRC & Financial Crime Prevention Summit.'],
        'faqs' => ['FAQs', 'FAQs | 2027 Mid-Year Summit', 'Answers to common questions about joining, recording, certificates and speaking at the 2027 Mid-Year Summit.'],
        'contact' => ['Contact', 'Contact and Media | 2027 Mid-Year Summit', 'Contact the summit team about registration, speaking, partnership, media or technical access.'],
    ],

    'agenda' => [
        ['12:00–12:10', 'Welcome and opening remarks'],
        ['12:10–12:35', 'Opening keynote: Governing through disruption'],
        ['12:35–13:15', 'Plenary 1: Leadership, politics and professional independence'],
        ['13:15–13:25', 'Short break'],
        ['13:25–14:05', 'Plenary 2: Enterprise risk and resilience in an unstable world'],
        ['14:05–14:45', 'Plenary 3: Responsible AI, agentic systems and digital trust'],
        ['14:45–14:55', 'Short break'],
        ['14:55–15:35', 'Plenary 4: Compliance that enables responsible growth'],
        ['15:35–15:55', 'Closing conversation: Financial integrity and cooperation across borders'],
        ['15:55–16:00', 'Key takeaways and close'],
    ],

    'times' => [
        'London' => '12:00–16:00',
        'Lagos' => '12:00–16:00',
        'Johannesburg and Lilongwe' => '13:00–17:00',
        'Nairobi' => '14:00–18:00',
        'Dubai' => '15:00–19:00',
        'New Delhi' => '16:30–20:30',
        'Singapore' => '19:00–23:00',
        'New York' => '07:00–11:00',
    ],

    // [session, what it covers, the question it starts from]
    'sessions' => [
        ['Leadership, politics and professional independence', 'Board accountability, ethical leadership, political and commercial pressure, institutional independence and the protection of professional standards.', 'What should a professional do when the lawful or ethical decision conflicts with what powerful stakeholders want?'],
        ['Enterprise risk and resilience in an unstable world', 'Geopolitical uncertainty, climate events, supply chains, operational resilience, third parties and crisis preparedness.', 'Are organisations preparing for plausible disruption, or simply maintaining risk registers that describe the past?'],
        ['Responsible AI, agentic systems and digital trust', 'AI governance, autonomous agents, deepfakes, privacy, cyber risk, model accountability and human oversight.', 'When an AI-supported decision causes harm, who must explain it, correct it and accept responsibility?'],
        ['Compliance that enables responsible growth', 'Regulatory change, proportionality, compliance culture, innovation, non-financial sectors and the relationship between controls and performance.', 'How can compliance challenge bad decisions without becoming a barrier to legitimate innovation and growth?'],
        ['Financial integrity and cooperation across borders', 'Fraud, corruption, financial crime, information-sharing, enforcement cooperation and institutional trust.', 'Why can illicit value and digital deception still move faster than institutional cooperation?'],
    ],

    'partnerships' => $partnerships,

    'forms' => [
        'registration' => [
            'page' => 'register',
            'submit' => 'Register now',
            'thanks' => 'Thank you. We have received your registration. Once it has been accepted, we will email you instructions for joining the summit.',
            'fields' => UpcomingEvents::PERSON + [
                'sector' => ['Sector', 'text', true, 'For example, banking, health or government.'],
                'interest' => ['Main area of interest', 'select', true, ['Governance and leadership', 'Enterprise risk and resilience', 'Compliance and ethics', 'Responsible AI and technology', 'Cybersecurity and privacy', 'Financial crime prevention', 'Audit and assurance', 'Something else']],
                'requirements' => ['Accessibility requirements', 'textarea', false],
            ],
        ],
        'partnership' => [
            'page' => 'partner',
            'submit' => 'Send partnership enquiry',
            'thanks' => 'Thank you. We have received your partnership enquiry and will reply by email.',
            'fields' => UpcomingEvents::PERSON + [
                'request' => ['What would you like?', 'select', true, ['The partnership prospectus', 'To discuss a custom package']],
                'area' => ['Partnership type', 'select', false, array_column($partnerships, 0)],
                'message' => ['What would you like to achieve?', 'textarea', false],
            ],
        ],
        'contact' => [
            'page' => 'contact',
            'submit' => 'Send message',
            'thanks' => 'Thank you. We have received your message and will reply by email.',
            'fields' => UpcomingEvents::PERSON + [
                'about' => ['Enquiry type', 'select', true, ['Registration', 'Speaking', 'Partnership', 'Media access', 'Media kit', 'Technical access', 'Something else']],
                'message' => ['Message', 'textarea', true],
            ],
        ],
    ],
];

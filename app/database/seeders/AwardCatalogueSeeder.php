<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Award;
use App\Models\AwardProgram;
use App\Models\AwardRubricCriterion;
use App\Models\Category;
use App\Models\Sector;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class AwardCatalogueSeeder extends Seeder
{
    /**
     * Seeds the standardized 2027 catalogue (8 categories, 30 coded awards,
     * OE01-IN03, each with its 5-criterion weighted judging rubric) against
     * whichever connection this seeder is invoked with (e.g. `php artisan
     * db:seed --class=AwardCatalogueSeeder --database=grcawards_uk`).
     *
     * Idempotent: upserts the 2027 AwardProgram by (name, year), categories by
     * (award_program_id, name), awards by (award_program_id, code), and rubric
     * criteria by (award_id, sort_order) — safe to re-run after editing
     * catalogue copy without creating duplicates.
     *
     * Deliberately does not touch the live 2026 award program or its awards,
     * which have no codes/rubric and are not part of this catalogue.
     *
     * @return void
     */
    public function run()
    {
        $connection = $this->resolveConnection();

        // Pre-existing, untracked schema drift on the live Africa/Europe databases:
        // `has_nominees` on `awards` has no migration anywhere and no default.
        $hasNomineesColumn = Schema::connection($connection)->hasColumn('awards', 'has_nominees');

        $adminId = Admin::on($connection)->min('id');

        $program = AwardProgram::on($connection)->firstOrCreate(
            ['name' => 'GRCFinCrimeAwards2027', 'year' => 2027],
            ['location' => 'TBD', 'admin_id' => $adminId, 'status' => false]
        );

        foreach ($this->categories() as $categoryData) {
            $category = Category::on($connection)->firstOrCreate(
                ['award_program_id' => $program->id, 'name' => $categoryData['name']],
                ['description' => $categoryData['description']]
            );

            $sector = Sector::on($connection)->firstOrCreate(
                ['award_program_id' => $program->id, 'category_id' => $category->id, 'name' => 'General']
            );

            foreach ($categoryData['awards'] as $awardData) {
                $award = Award::on($connection)->firstOrNew(
                    ['award_program_id' => $program->id, 'code' => $awardData['code']]
                );

                $attributes = [
                    'sector_id' => $sector->id,
                    'name' => $awardData['name'],
                    'description' => $awardData['description'],
                    'criteria' => $awardData['criteria'],
                    'is_judges_only' => $awardData['is_judges_only'] ?? false,
                ];

                // has_nominees isn't part of this catalogue's data model, isn't
                // fillable, and has no migration anywhere (untracked legacy
                // column on the live Africa/Europe databases only) — supply it
                // only where it exists, via forceFill so the guard is irrelevant.
                if ($hasNomineesColumn && !$award->exists) {
                    $attributes['has_nominees'] = 0;
                }

                $award->forceFill($attributes)->save();

                foreach ($awardData['rubric'] as $criterionData) {
                    AwardRubricCriterion::on($connection)->updateOrCreate(
                        ['award_id' => $award->id, 'sort_order' => $criterionData['sort_order']],
                        ['label' => $criterionData['label'], 'weight_pct' => $criterionData['weight_pct']]
                    );
                }
            }
        }
    }

    private function resolveConnection()
    {
        return $this->command && $this->command->option('database')
            ? $this->command->option('database')
            : config('database.default');
    }

    private function criteria(array $eligibility, string $whoCanBeNominated)
    {
        return 'Who can be nominated: ' . $whoCanBeNominated . "\n\nEligibility: " . implode('; ', $eligibility) . '.';
    }

    /**
     * Every award in the source doc's catalogue uses the same 25/20/25/20/10
     * weighting, with the 20% "quality of evidence" criterion worded
     * identically everywhere — only areas 1, 2, 3 and 5 vary per award.
     */
    private function rubric(string $area1, string $area2, string $area3, string $area5)
    {
        return [
            ['label' => $area1, 'weight_pct' => 25, 'sort_order' => 1],
            ['label' => $area2, 'weight_pct' => 20, 'sort_order' => 2],
            ['label' => $area3, 'weight_pct' => 25, 'sort_order' => 3],
            ['label' => 'Quality and credibility of supporting evidence', 'weight_pct' => 20, 'sort_order' => 4],
            ['label' => $area5, 'weight_pct' => 10, 'sort_order' => 5],
        ];
    }

    private function categories()
    {
        return [
            [
                'name' => 'Organisational Excellence',
                'description' => 'Recognises organisations demonstrating outstanding governance, financial crime prevention and proportionate controls at enterprise and SME scale.',
                'awards' => [
                    [
                        'code' => 'OE01',
                        'name' => 'Organisational Excellence in Governance, Risk & Compliance',
                        'description' => 'Recognises outstanding governance, enterprise risk management and regulatory compliance embedded in strategy, leadership and operations.',
                        'criteria' => $this->criteria([
                            'Operational GRC framework', 'Board or executive oversight',
                            'Risk identification, assessment, monitoring and reporting',
                            'Internal controls and compliance assurance', 'Measurable improvements and ethical culture',
                        ], 'Private companies, financial institutions, public enterprises, non-profits and institutions across industries.'),
                        'rubric' => $this->rubric(
                            'Governance structure and leadership accountability',
                            'Risk management and compliance effectiveness',
                            'Measurable organisational achievements',
                            'Ethical culture and sustainability'
                        ),
                    ],
                    [
                        'code' => 'OE02',
                        'name' => 'Organisational Excellence in Financial Crime Prevention',
                        'description' => 'Recognises exceptional prevention, detection, investigation and mitigation of money laundering, terrorist financing, fraud, bribery, corruption and sanctions violations.',
                        'criteria' => $this->criteria([
                            'Risk-based financial crime framework', 'Customer or third-party due diligence as applicable',
                            'Monitoring, detection and investigation', 'Escalation and reporting',
                            'Measurable control effectiveness and staff training',
                        ], 'Financial institutions, commercial organisations, regulated businesses, professional services and technology companies.'),
                        'rubric' => $this->rubric(
                            'Financial crime prevention strategy and governance',
                            'Detection, prevention and investigation capabilities',
                            'Demonstrable financial crime prevention outcomes',
                            'Ethical conduct and continuous improvement'
                        ),
                    ],
                    [
                        'code' => 'OE03',
                        'name' => 'SME Excellence in GRC & Financial Crime Prevention',
                        'description' => 'Recognises smaller enterprises implementing effective, proportionate governance and financial crime controls.',
                        'criteria' => $this->criteria([
                            'Fewer than 250 employees globally including controlled entities (proposed definition)',
                            'Active regional operations', 'Defined governance and risk responsibilities',
                            'Proportionate controls', 'Measurable improvements relative to resources',
                        ], 'SMEs, start-ups and independent businesses across industries.'),
                        'rubric' => $this->rubric(
                            'Governance and risk ownership',
                            'Proportionality and effectiveness of controls',
                            'Business improvements and measurable achievements',
                            'Ethical conduct and sustainable growth'
                        ),
                    ],
                ],
            ],
            [
                'name' => 'Sector Excellence',
                'description' => 'Recognises excellence in governance, risk, compliance and financial crime prevention across banking, insurance, investment, FinTech, healthcare, energy, technology and industrial sectors.',
                'awards' => [
                    [
                        'code' => 'SE01',
                        'name' => 'Banking, Microfinance & Inclusive Finance Excellence',
                        'description' => 'Recognises exceptional banking governance, prudential risk, compliance, customer protection and financial crime prevention.',
                        'criteria' => $this->criteria([
                            'Regulatory authorisation where required', 'Credit, liquidity, operational and conduct risk controls',
                            'AML and KYC', 'Consumer protection and fair treatment', 'Internal assurance and responsible inclusion',
                        ], 'Banks, development banks, digital banks, microfinance institutions, credit unions, cooperatives and lenders.'),
                        'rubric' => $this->rubric(
                            'Banking governance and prudential risk management',
                            'Financial crime prevention and regulatory compliance',
                            'Customer protection and measurable performance',
                            'Ethical banking and financial inclusion'
                        ),
                    ],
                    [
                        'code' => 'SE02',
                        'name' => 'Insurance & Reinsurance Excellence',
                        'description' => 'Recognises risk governance, regulatory compliance, fraud prevention, policyholder protection and resilience.',
                        'criteria' => $this->criteria([
                            'Appropriate licensing', 'Underwriting, claims and enterprise risk controls',
                            'Insurance fraud prevention', 'Policyholder protection and complaints management',
                            'Regulatory compliance and assurance',
                        ], 'Life and general insurers, reinsurers, brokers and intermediaries.'),
                        'rubric' => $this->rubric(
                            'Insurance governance and risk management',
                            'Fraud prevention and regulatory compliance',
                            'Policyholder protection and measurable outcomes',
                            'Ethics and sustainable insurance practices'
                        ),
                    ],
                    [
                        'code' => 'SE03',
                        'name' => 'Investment, Asset Management & Pension Excellence',
                        'description' => 'Recognises fiduciary responsibility, investment governance, market conduct and investor or pension beneficiary protection.',
                        'criteria' => $this->criteria([
                            'Authorisation where applicable', 'Investment and fiduciary governance',
                            'Market, liquidity and operational risk controls', 'Financial crime and investor due diligence',
                            'Transparent disclosures and beneficiary protection',
                        ], 'Asset managers, investment firms, fund managers, wealth managers, pension administrators, custodians and securities firms.'),
                        'rubric' => $this->rubric(
                            'Investment governance and fiduciary accountability',
                            'Risk management and regulatory compliance',
                            'Investor and beneficiary protection outcomes',
                            'Transparency and responsible investment'
                        ),
                    ],
                    [
                        'code' => 'SE04',
                        'name' => 'FinTech, Payments & Digital Assets Excellence',
                        'description' => 'Recognises secure, compliant and responsible digital finance, payment, blockchain and virtual asset innovation.',
                        'criteria' => $this->criteria([
                            'Licensing or registration where required', 'Digital onboarding and identity verification',
                            'Transaction monitoring and fraud prevention', 'AML, sanctions and digital asset risk controls',
                            'Cybersecurity, privacy and consumer protection', 'Operational services with results',
                        ], 'FinTech, payment providers, mobile money, e-money institutions, blockchain businesses, digital asset custodians, exchanges and VASPs.'),
                        'rubric' => $this->rubric(
                            'Digital financial risk governance',
                            'Financial crime prevention and regulatory controls',
                            'Innovation, consumer protection and measurable outcomes',
                            'Responsible technology and business conduct'
                        ),
                    ],
                    [
                        'code' => 'SE05',
                        'name' => 'Healthcare, Pharmaceuticals & Life Sciences Excellence',
                        'description' => 'Recognises clinical governance, patient safety, regulatory compliance, information governance, ethical procurement and fraud prevention.',
                        'criteria' => $this->criteria([
                            'Licensing or accreditation where applicable', 'Clinical or product safety governance',
                            'Patient and research data protection', 'Ethical procurement and anti-bribery',
                            'Quality assurance and regulatory compliance', 'Measurable safety or performance improvements',
                        ], 'Hospitals, healthcare providers, pharmaceuticals, medical devices, laboratories, biotechnology and health technology.'),
                        'rubric' => $this->rubric(
                            'Clinical, product and organisational governance',
                            'Regulatory compliance and ethical procurement',
                            'Safety, quality and measurable performance outcomes',
                            'Patient protection and ethical practices'
                        ),
                    ],
                    [
                        'code' => 'SE06',
                        'name' => 'Energy, Utilities & Natural Resources Excellence',
                        'description' => 'Recognises environmental responsibility, operational risk, compliance and anti-corruption across resource sectors.',
                        'criteria' => $this->criteria([
                            'Applicable licences and permits', 'Environmental, health and safety controls',
                            'Anti-bribery and corruption', 'Supplier due diligence', 'Continuity and resilience',
                            'Sustainable business practices',
                        ], 'Oil and gas, renewables, electricity, water utilities, mining and related operators.'),
                        'rubric' => $this->rubric(
                            'Operational and environmental governance',
                            'Regulatory compliance and supply chain integrity',
                            'Safety, resilience and measurable outcomes',
                            'Responsible resource management'
                        ),
                    ],
                    [
                        'code' => 'SE07',
                        'name' => 'Technology & Telecommunications Excellence',
                        'description' => 'Recognises digital governance, cybersecurity, information management, compliance and responsible innovation.',
                        'criteria' => $this->criteria([
                            'Technology governance', 'Cybersecurity and data protection', 'Regulatory compliance',
                            'Digital supply chain risk management', 'Responsible development', 'Service reliability and resilience',
                        ], 'Telecom operators, software companies, cloud providers, data centres, digital platforms and cybersecurity businesses.'),
                        'rubric' => $this->rubric(
                            'Technology governance and digital risk management',
                            'Cybersecurity, privacy and regulatory compliance',
                            'Innovation, reliability and measurable outcomes',
                            'Digital ethics and responsible technology'
                        ),
                    ],
                    [
                        'code' => 'SE08',
                        'name' => 'Industrial, Infrastructure & Commercial Sector Excellence',
                        'description' => 'Recognises operational governance, ethical procurement, compliance and financial integrity across industrial and commercial sectors.',
                        'criteria' => $this->criteria([
                            'Sector-appropriate risk governance', 'Safety, quality and operational controls',
                            'Responsible procurement and third-party checks', 'Fraud and anti-corruption controls',
                            'Applicable regulatory compliance', 'Measurable improvements',
                        ], 'Manufacturing, engineering, construction, infrastructure, aviation, maritime, logistics, agriculture, retail, hospitality, real estate and professional services.'),
                        'rubric' => $this->rubric(
                            'Sector-specific governance and operational risk management',
                            'Regulatory compliance and procurement integrity',
                            'Quality, safety and measurable business outcomes',
                            'Ethical and sustainable business practices'
                        ),
                    ],
                ],
            ],
            [
                'name' => 'Individual & Leadership Excellence',
                'description' => 'Recognises individual professionals and senior leaders demonstrating exceptional expertise, strategic leadership and measurable impact in GRC and financial crime prevention.',
                'awards' => [
                    [
                        'code' => 'IL01',
                        'name' => 'GRC Professional of the Year',
                        'description' => 'Recognises exceptional technical expertise and personal contributions to governance, risk and compliance.',
                        'criteria' => $this->criteria([
                            'Relevant professional experience', 'Individual ownership of achievements',
                            'Sound technical knowledge', 'Organisational or industry improvements',
                            'Ethical conduct and professional development',
                        ], 'GRC practitioners, risk managers, compliance officers, regulatory affairs and assurance professionals.'),
                        'rubric' => $this->rubric(
                            'Professional expertise and technical competence',
                            'Innovation and practical implementation',
                            'Measurable individual contributions',
                            'Professional ethics and continuous development'
                        ),
                    ],
                    [
                        'code' => 'IL02',
                        'name' => 'Governance, Risk & Compliance Leader of the Year',
                        'description' => 'Recognises senior strategic leadership in GRC transformation, accountability and risk-informed decision-making.',
                        'criteria' => $this->criteria([
                            'Strategic or executive responsibilities', 'Leadership in GRC framework development',
                            'Board and stakeholder engagement', 'Measurable governance or control improvements',
                            'Team development and ethical leadership',
                        ], 'CROs, CCOs, governance directors, heads of GRC and senior assurance leaders.'),
                        'rubric' => $this->rubric(
                            'Strategic leadership and vision',
                            'Governance transformation and stakeholder engagement',
                            'Measurable organisational and industry impact',
                            'Ethical leadership and talent development'
                        ),
                    ],
                    [
                        'code' => 'IL03',
                        'name' => 'Financial Crime & Fraud Prevention Leader of the Year',
                        'description' => 'Recognises strategic leadership in combating money laundering, terrorist financing, fraud, bribery, corruption and sanctions violations.',
                        'criteria' => $this->criteria([
                            'Leadership responsibility', 'Financial crime strategy development',
                            'Oversight of monitoring, investigations and reporting', 'Measurable control improvements',
                            'Lawful and ethical practice',
                        ], 'MLROs, heads of financial crime, fraud leaders, sanctions specialists, forensic leaders and senior investigators.'),
                        'rubric' => $this->rubric(
                            'Strategic leadership and financial crime expertise',
                            'Prevention, detection and investigation effectiveness',
                            'Measurable professional and institutional outcomes',
                            'Ethics, accountability and professional development'
                        ),
                    ],
                    [
                        'code' => 'IL04',
                        'name' => 'GRC Woman of the Year',
                        'description' => 'Celebrates women advancing GRC through expertise, leadership, innovation and professional achievement.',
                        'criteria' => $this->criteria([
                            'Relevant achievements', 'Individual contribution', 'Leadership, influence or innovation',
                            'Measurable impact', 'Ethical conduct; mentorship encouraged, not mandatory',
                        ], 'Women in governance, risk, compliance, internal control, regulatory affairs and assurance across industries.'),
                        'rubric' => $this->rubric(
                            'Professional expertise and leadership',
                            'Strategic contribution and innovation',
                            'Measurable organisational or industry impact',
                            'Professional integrity and advancement of opportunity'
                        ),
                    ],
                    [
                        'code' => 'IL05',
                        'name' => 'Financial Crime Prevention Woman of the Year',
                        'description' => 'Recognises women achieving exceptional results in financial crime prevention, detection and investigation.',
                        'criteria' => $this->criteria([
                            'Relevant experience', 'Individual prevention or investigation contributions',
                            'Leadership or technical innovation', 'Measurable effectiveness', 'Lawful and ethical practice',
                        ], 'Women in AML, CTF, sanctions, fraud, forensic investigations, intelligence and anti-corruption.'),
                        'rubric' => $this->rubric(
                            'Financial crime expertise and professional leadership',
                            'Innovation and effectiveness of interventions',
                            'Measurable prevention or investigation outcomes',
                            'Professional integrity and industry contribution'
                        ),
                    ],
                    [
                        'code' => 'IL06',
                        'name' => 'Internal Audit & Assurance Professional of the Year',
                        'description' => 'Recognises independent assurance and audit contributions to effective governance, internal controls and risk management.',
                        'criteria' => $this->criteria([
                            'Relevant audit experience', 'Risk-based assurance activities', 'Independence and objectivity',
                            'Measurable control improvements', 'Stakeholder communication and remediation monitoring',
                        ], 'Internal auditors, chief audit executives, IT auditors and risk or compliance assurance practitioners.'),
                        'rubric' => $this->rubric(
                            'Professional competence and audit methodology',
                            'Independence, objectivity and assurance quality',
                            'Measurable governance and control improvements',
                            'Professional ethics and continuous development'
                        ),
                    ],
                    [
                        'code' => 'IL07',
                        'name' => 'GRC & Financial Crime Prevention Rising Star of the Year',
                        'description' => 'Recognises emerging professionals demonstrating initiative, development and early-career achievements.',
                        'criteria' => $this->criteria([
                            'No more than five years of relevant experience (proposed)', 'No age restriction',
                            'Achievements relative to career stage', 'Initiative and problem-solving',
                            'Continuous learning and leadership potential',
                        ], 'Graduates, analysts, junior practitioners and career transitioners.'),
                        'rubric' => $this->rubric(
                            'Professional development and technical potential',
                            'Initiative, innovation and problem-solving',
                            'Measurable early-career achievements',
                            'Professional integrity and leadership potential'
                        ),
                    ],
                ],
            ],
            [
                'name' => 'Solution & Service Provider Excellence',
                'description' => 'Recognises technology, advisory, training and recruitment providers strengthening institutional GRC and financial crime prevention capability.',
                'awards' => [
                    [
                        'code' => 'SP01',
                        'name' => 'GRC & Financial Crime Prevention Technology Solution Provider of the Year',
                        'description' => 'Recognises effective, innovative and commercially deployed platforms improving GRC and financial crime prevention.',
                        'criteria' => $this->criteria([
                            'Operational commercially available solution', 'Successful customer deployment',
                            'Measurable improvements', 'Cybersecurity and privacy', 'Customer support and product governance',
                            'Responsible AI where applicable',
                        ], 'GRC software, RegTech, risk intelligence, AML, screening, fraud, identity and monitoring providers.'),
                        'rubric' => $this->rubric(
                            'Product capabilities and innovation',
                            'Security, integration and implementation effectiveness',
                            'Verified customer outcomes and business impact',
                            'Responsible technology and product governance'
                        ),
                    ],
                    [
                        'code' => 'SP02',
                        'name' => 'GRC & Financial Crime Prevention Advisory Firm of the Year',
                        'description' => 'Recognises high-quality independent advisory services improving GRC and financial crime capabilities.',
                        'criteria' => $this->criteria([
                            'Established advisory services', 'Relevant expertise', 'Completed engagements',
                            'Independence and confidentiality', 'Client satisfaction and measurable results',
                        ], 'Management consultancies, GRC specialists, forensic and risk advisory firms.'),
                        'rubric' => $this->rubric(
                            'Advisory expertise and professional quality',
                            'Delivery methodology and client engagement',
                            'Measurable client outcomes',
                            'Professional independence and ethical conduct'
                        ),
                    ],
                    [
                        'code' => 'SP03',
                        'name' => 'GRC & Financial Crime Prevention Training Provider of the Year',
                        'description' => 'Recognises exceptional learning, certification, capacity-building and workforce development.',
                        'criteria' => $this->criteria([
                            'Relevant programmes', 'Qualified trainers and quality assurance',
                            'Industry-relevant curricula and assessment', 'Successful delivery',
                            'Measurable learning outcomes',
                        ], 'Universities, professional institutes, certification bodies, corporate and online training providers.'),
                        'rubric' => $this->rubric(
                            'Curriculum quality and industry relevance',
                            'Training delivery and educational quality assurance',
                            'Measurable learner and professional outcomes',
                            'Accessibility and educational integrity'
                        ),
                    ],
                    [
                        'code' => 'SP04',
                        'name' => 'GRC & Financial Crime Prevention Recruitment & Talent Partner of the Year',
                        'description' => 'Recognises specialist recruitment and talent development strengthening institutional GRC capabilities.',
                        'criteria' => $this->criteria([
                            'Relevant specialist services', 'Successful placements or development programmes',
                            'Candidate assessment methodology', 'Fair recruitment, privacy and employment ethics',
                            'Positive client and candidate outcomes',
                        ], 'Recruitment agencies, executive search, staffing and talent development organisations.'),
                        'rubric' => $this->rubric(
                            'Specialist industry knowledge and recruitment capability',
                            'Candidate assessment and service quality',
                            'Measurable client and candidate outcomes',
                            'Ethical recruitment and inclusive talent development'
                        ),
                    ],
                ],
            ],
            [
                'name' => 'Public Sector & Institutional Excellence',
                'description' => 'Recognises public sector bodies, law enforcement and regulatory institutions demonstrating accountable governance, effective investigation and supervisory excellence.',
                'awards' => [
                    [
                        'code' => 'PS01',
                        'name' => 'Excellence in Public Sector Governance, Risk & Compliance',
                        'description' => 'Recognises transparency, accountable public resource management, effective risk controls and service delivery.',
                        'criteria' => $this->criteria([
                            'Institutional accountability', 'Public resource and operational risk management',
                            'Procurement and financial controls', 'Anti-corruption measures',
                            'Measurable service or institutional improvements',
                        ], 'Ministries, agencies, local authorities, departments, state-owned enterprises and public bodies.'),
                        'rubric' => $this->rubric(
                            'Institutional governance and public accountability',
                            'Procurement integrity and internal control effectiveness',
                            'Measurable public service and institutional outcomes',
                            'Transparency and ethical stewardship'
                        ),
                    ],
                    [
                        'code' => 'PS02',
                        'name' => 'Excellence in Law Enforcement & Financial Crime Investigation',
                        'description' => 'Recognises lawful, accountable and effective financial crime enforcement and investigation.',
                        'criteria' => $this->criteria([
                            'Recognised legal mandate', 'Institutional accountability', 'Effective prevention or investigations',
                            'Inter-agency collaboration where appropriate', 'Lawful procedures, confidentiality and human rights',
                            'Verified outcomes',
                        ], 'Police, FIUs, anti-corruption commissions, economic crime agencies, customs and authorised investigators.'),
                        'is_judges_only' => true,
                        'rubric' => $this->rubric(
                            'Investigative governance and institutional accountability',
                            'Investigation effectiveness and professional standards',
                            'Verified prevention, enforcement or institutional outcomes',
                            'Ethics, legality and procedural integrity'
                        ),
                    ],
                    [
                        'code' => 'PS03',
                        'name' => 'Regulatory & Supervisory Institution of the Year',
                        'description' => 'Recognises effective regulation, market integrity, consumer protection and institutional stability.',
                        'criteria' => $this->criteria([
                            'Statutory or delegated mandate', 'Risk-based supervision', 'Evidence of compliance improvements',
                            'Transparent and proportionate practices', 'Stakeholder engagement',
                            'Measurable market or consumer outcomes',
                        ], 'Central banks, securities, insurance, pension, privacy and competition authorities and statutory supervisors.'),
                        'is_judges_only' => true,
                        'rubric' => $this->rubric(
                            'Regulatory strategy and risk-based supervision',
                            'Transparency, proportionality and supervisory effectiveness',
                            'Measurable regulatory and market outcomes',
                            'Institutional independence and integrity'
                        ),
                    ],
                ],
            ],
            [
                'name' => 'Media, Education & Advocacy',
                'description' => 'Recognises media, academic and advocacy contributions that advance public understanding of GRC and financial crime prevention.',
                'awards' => [
                    [
                        'code' => 'MA01',
                        'name' => 'GRC & Financial Crime Prevention Media, Thought Leadership & Advocacy Award',
                        'description' => 'Recognises public understanding, professional education, research, journalism and responsible advocacy.',
                        'criteria' => $this->criteria([
                            'Relevant contributions', 'Published work or educational campaigns', 'Accuracy and independence',
                            'Audience engagement', 'Meaningful educational or societal impact',
                        ], 'Journalists, publishers, authors, academics, researchers, influencers, podcasters, associations, NGOs and advocates.'),
                        'rubric' => $this->rubric(
                            'Content quality, accuracy and professional relevance',
                            'Thought leadership, accessibility and engagement',
                            'Measurable educational or societal impact',
                            'Editorial independence and ethical communication'
                        ),
                    ],
                ],
            ],
            [
                'name' => 'Team Excellence',
                'description' => 'Recognises collective team excellence and measurable contributions to GRC, assurance or financial crime prevention.',
                'awards' => [
                    [
                        'code' => 'TE01',
                        'name' => 'GRC & Financial Crime Prevention Team of the Year',
                        'description' => 'Recognises collective excellence, collaboration and measurable contributions to GRC, assurance or financial crime prevention.',
                        'criteria' => $this->criteria([
                            'Established team and clear responsibilities', 'Collective achievement',
                            'Team governance and accountability', 'Control or operational improvements',
                            'Measurable outcomes', 'Professional development and ethics',
                        ], 'GRC, risk, AML, fraud, sanctions, monitoring, investigation, audit, cyber risk and multidisciplinary teams.'),
                        'rubric' => $this->rubric(
                            'Team governance, collaboration and professional capability',
                            'Innovation and operational effectiveness',
                            'Measurable collective achievements',
                            'Team culture, integrity and professional development'
                        ),
                    ],
                ],
            ],
            [
                'name' => 'Innovation, Future-Readiness & Distinguished Achievement',
                'description' => 'Recognises innovation in AI, cybersecurity, data governance and ESG/resilience, and sustained distinguished lifetime contribution to the profession.',
                'awards' => [
                    [
                        'code' => 'IN01',
                        'name' => 'Excellence in AI, Cybersecurity, Data Governance & Digital Innovation',
                        'description' => 'Recognises implemented innovations in AI, cybersecurity, data governance, analytics, automation and transformation.',
                        'criteria' => $this->criteria([
                            'Operational initiative, not concept only', 'Defined risk or business challenge',
                            'Measurable improvements', 'Technology risk and data protection',
                            'Human oversight and model governance where applicable', 'Ethical implementation',
                        ], 'Individuals, organisations and teams implementing responsible technology and digital innovation.'),
                        'rubric' => $this->rubric(
                            'Innovation, technical quality and strategic relevance',
                            'Security, governance and implementation effectiveness',
                            'Measurable risk reduction or transformation outcomes',
                            'Responsible technology and ethical innovation'
                        ),
                    ],
                    [
                        'code' => 'IN02',
                        'name' => 'Excellence in ESG, Sustainable Governance & Operational Resilience',
                        'description' => 'Recognises sustainability, responsible supply chains, ethical governance and operational preparedness.',
                        'criteria' => $this->criteria([
                            'Implemented ESG, sustainability or resilience initiative', 'Executive accountability',
                            'Relevant environmental, social, operational and third-party controls', 'Measurable improvements',
                            'Transparent reporting and safeguards against misleading claims',
                        ], 'Organisations and teams in public, private and non-profit sectors.'),
                        'rubric' => $this->rubric(
                            'Strategic governance and initiative relevance',
                            'Implementation, risk management and control effectiveness',
                            'Measurable sustainability or resilience outcomes',
                            'Ethical stewardship and long-term value'
                        ),
                    ],
                    [
                        'code' => 'IN03',
                        'name' => 'Lifetime Achievement in GRC & Financial Crime Prevention',
                        'description' => 'The highest individual distinction for sustained distinguished service and lasting professional or societal impact.',
                        'criteria' => $this->criteria([
                            'At least 20 years of relevant contribution (proposed)', 'Sustained excellence',
                            'Significant institutional or industry contribution', 'Impact beyond routine duties',
                            'Established ethical leadership; career-wide assessment',
                        ], 'Distinguished executives, regulators, policymakers, academics, pioneers and professional leaders.'),
                        'is_judges_only' => true,
                        'rubric' => $this->rubric(
                            'Sustained distinguished professional service',
                            'Contribution to institutional and industry development',
                            'Lasting professional and societal impact',
                            'Professional integrity and ethical legacy'
                        ),
                    ],
                ],
            ],
        ];
    }
}

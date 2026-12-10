@extends('layouts.page')

@section('title', 'Media Centre')
@section('crumb', 'Media Centre')
@section('heading')
  Media <span class="ac">Centre.</span>
@endsection
@section('intro', 'Press coverage and photographs from the awards and summit.')

@section('content')
<section class="band white">
  <div class="wrap">
    <div class="sec-eyebrow">Press coverage</div>
    <h2 class="sec-title">In the <span class="ac">news.</span></h2>
    <div class="grid g2" style="margin-top:26px">
      @foreach([
        ['BusinessDay', 'November 2024', 'GRC & FinCrime Awards & Summit 2024 to celebrate individuals’ and organisations’ expertise', 'https://businessday.ng/bd-weekender/article/grc-fincrime-awards-summit-2024-to-celebrate-individuals-organisations-expertise-in-the-sector/?amp'],
        ['The Guardian', '25 October 2024', '2024 GRC & FinCrime Summit to tackle digital governance and compliance', 'https://guardian.ng/issue/2024-grc-fincrime-summit-to-tackle-digital-governance-and-compliance/'],
        ['Vanguard', '21 July 2024', 'Corporate integrity takes centre stage at GRC’s FinCrime Summit', 'https://www.vanguardngr.com/2024/07/corporate-integrity-takes-center-stage-at-grcs-fincrime-summit/'],
        ['Vanguard', '25 November 2023', 'GTBank, others win GRC & FinCrime Prevention Awards', 'https://www.vanguardngr.com/2023/11/gtbank-others-win-grc-fincrime-prevention-awards/'],
        ['The Sun', '23 November 2022', 'Sanwo-Olu, Makinde, Zenith Bank, other finalists emerge in 2022 GRC & FinCrime Prevention Awards', 'https://www.sunnewsonline.com/sanwo-olu-makinde-zenith-bank-other-finalists-emerge-in-2022-grc-fincrime-prevention-awards/'],
        ['Vanguard', '21 November 2022', 'Sanwo-Olu, Makinde, Zenith Bank, other finalists emerge for 2022 GRC & FinCrime Prevention Awards', 'https://www.vanguardngr.com/2022/11/sanwo-olu-makinde-zenith-bank-other-finalists-emerge-for-2022-grc-fincrime-prevention-awards/'],
        ['BusinessDay', '15 September 2021', 'TMC organises GRC & FinCrime Prevention Awards to promote excellence', 'https://businessday.ng/companies/article/tmc-organises-grc-fincrime-prevention-awards-to-promote-excellence/'],
        ['Pulse', '14 September 2021', 'Maiden edition of the Governance, Risk, Compliance and Financial Crime Prevention Award', 'https://www.pulse.ng/news/local/maiden-edition-of-governance-risk-compliance-and-financial-crime-prevention-award-to/qcf2q5j'],
        ['The Guardian', '11 September 2021', 'Why we instituted GRC & FinCrime Prevention Awards', 'https://guardian.ng/news/why-we-instituted-grc-fincrime-prevention-awards/'],
        ['Vanguard', '10 September 2021', 'TMC organises GRC and FinCrime Prevention Awards to encourage standards', 'https://www.vanguardngr.com/2021/09/tmc-organises-grc-and-fincrime-prevention-awards-to-encourage-standards/'],
      ] as [$outlet, $date, $headline, $url])
      <a class="card" href="{{ $url }}" target="_blank" rel="noopener">
        <div class="k" style="font-size:12px">{{ $outlet }} · {{ $date }}</div>
        <h3>{{ $headline }}</h3>
      </a>
      @endforeach
    </div>
  </div>
</section>

<section class="band cream" id="galleries">
  <div class="wrap">
    <div class="sec-eyebrow">Photographs</div>
    <h2 class="sec-title">Photo <span class="ac">galleries.</span></h2>
    <a class="btn btn-navy" style="margin-top:20px" href="{{ route('show_pictures_categories') }}">View Photo Galleries</a>
  </div>
</section>
@endsection

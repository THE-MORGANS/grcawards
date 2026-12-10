@extends('layouts.page')

@section('title', 'Our History & Journey')
@section('crumb', 'History & Journey')
@section('heading')
  Our history <span class="ac">&amp; journey.</span>
@endsection
@section('intro', 'From African origins to a global platform for excellence.')

@section('content')
<section class="band white">
  <div class="wrap">
    <div class="grid g2" style="align-items:start">
      <div>
        <h2 class="sec-title" style="font-size:28px">Recognising work that <span class="ac">often goes unnoticed.</span></h2>
        <p class="sec-intro">The GRC &amp; Financial Crime Prevention Global Awards &amp; Summit was founded by Dr. Foluso Saheed Amusa under THE MORGANS Consortium, with a vision to establish an internationally respected platform for recognising excellence in governance, risk management, regulatory compliance and financial crime prevention.</p>
        <p class="sec-intro">The initiative emerged from a recognition that the contributions of professionals protecting institutions, economies and communities from governance failures and financial crime often go unnoticed. It was also conceived as a platform for responsible leadership, professional standards and collaboration across industries and borders.</p>
        <h3 style="margin-top:26px;font-size:20px;color:var(--navy)">Beyond financial services</h3>
        <p class="sec-intro">The programme now covers healthcare, energy, technology, telecommunications, transportation, professional services, public administration and other industries. The summit supports professional dialogue through keynotes, panel discussions, regulatory engagement and technology showcases.</p>
      </div>
      <div class="callout">
        <h3>Our journey through the years</h3>
        <div class="sched" style="margin-top:6px">
          @foreach([
            '2020–21' => 'Formative years in Lagos, with a public awards ceremony in December 2021',
            '2022' => 'Continued development of the awards and the professional community',
            '2023' => 'Wider professional engagement and institutional participation',
            '2024' => 'A focus on emerging risks and institutional preparedness',
            '2025' => 'Advisory Governing Council established',
            '2026' => 'Flagship Nairobi edition: The Global Perimeter – Building Resilient Institutions Across Borders',
            '2027' => 'Planned four-region structure, with up to 30 awards per edition',
          ] as $year => $milestone)
            <div class="sr"><div class="t">{{ $year }}</div><div class="d">{{ $milestone }}</div></div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

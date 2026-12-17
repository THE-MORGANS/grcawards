@extends('contents.voter.events.layout')
@section('heading', 'Sponsorship and partnerships')
@section('intro', 'For organisations seeking to support enterprise development, executive dialogue, innovation and regional commercial connections.')

@section('body')
<section class="band white">
  <div class="wrap">
    <h2 class="sec-title">Ways to be involved</h2>
    <table class="mw-table">
      <thead><tr><th scope="col">Opportunity</th><th scope="col">Potential involvement</th></tr></thead>
      <tbody>
        @foreach([
          'Lead event partner' => 'Support the overall Forum, Exhibition & Awards',
          'Forum partner' => 'Support business discussions and knowledge exchange',
          'Exhibition partner' => 'Support the exhibition and business showcase',
          'Awards partner' => 'Support the recognition programme, with judging independence maintained',
          'Innovation partner' => 'Support startup participation and innovation showcases',
          'Networking partner' => 'Support breakfast, lunch or structured networking',
          'Knowledge partner' => 'Contribute relevant research, expertise or sector insight',
          'Media partner' => 'Support editorial coverage and event visibility',
          'Institutional partner' => 'Support outreach, participation and business engagement',
        ] as $option => $role)
        <tr><th scope="row">{{ $option }}</th><td>{{ $role }}</td></tr>
        @endforeach
      </tbody>
    </table>
  </div>
</section>

<section class="band cream">
  <div class="wrap home-split">
    <h2 class="sec-title">What partners receive</h2>
    <div class="mw-text">
      <p>Benefits may include agreed branding, exhibition space, delegate passes, communications visibility and participation opportunities. Deliverables will be specified in each partnership agreement.</p>
      <p>Potential partners include businesses, financial institutions, development organisations, trade bodies, professional associations and enterprise support organisations.</p>
      <p>Speaking opportunities depend on programme relevance and editorial selection.</p>
      <div class="cta-row">
        <a class="btn btn-crimson" href="{{ route('event.show', ['event' => $key, 'page' => 'register', 'for' => 'Sponsor or partner']) }}#form">Request partnership information</a>
        <a class="btn btn-ghost" href="{{ route('event.show', ['event' => $key, 'page' => 'register', 'for' => 'Become a media or institutional partner']) }}#form">Media or institutional partner</a>
      </div>
    </div>
  </div>
</section>
@endsection

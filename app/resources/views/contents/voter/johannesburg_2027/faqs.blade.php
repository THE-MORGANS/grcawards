@extends('contents.voter.events.layout')
@section('heading', 'Frequently asked questions')
@section('intro', 'What this conference is, what to expect and how to prepare.')

@section('body')
<section class="band white">
  <div class="wrap">
    <div class="faq">
      @foreach([
        'Is this the GRC & Financial Crime Prevention Global Awards & Summit?' => 'No. The Awards & Summit is our annual flagship with an awards programme attached. This is a separate, standalone working conference with no awards element.',
        'Why cyber security at a financial crime conference?' => 'Because the two have stopped being separate problems. Ransomware raises sanctions questions, data breaches feed fraud, and both now sit under supervisory standards with deadlines attached. The functions still report separately in most institutions. The incidents do not arrive separately.',
        'Will there be an awards ceremony or gala dinner?' => 'No. There is a networking reception at the end of day one.',
        'What does registration include?' => 'Both conference days, all sessions, lunch and refreshments, and the networking reception. It does not include accommodation or travel.',
        'I need a visa. Can you help?' => 'We issue a letter of invitation to every registered delegate who needs one. Apply as early as you can.',
        'What is the dress code?' => 'Business. It is mid-winter in Johannesburg, so bring something warm for the mornings.',
      ] as $question => $answer)
      <details><summary>{{ $question }}</summary><p>{{ $answer }}</p></details>
      @endforeach
    </div>
  </div>
</section>
@endsection

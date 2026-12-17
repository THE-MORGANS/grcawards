@extends('contents.voter.nominate.layout')

@section('title', 'Nominate')
@section('heading', 'Your nomination')
@section('intro', $award->name)

@section('content')
  @if(session('nomination_submitted'))
    <div class="alert-box alert-success" role="status">
      <b>Thank you. Your nomination has been received.</b>
      <p>We will review it against the eligibility requirements. If you nominated someone else, we have
        asked for their consent by email. It can't be assessed until they accept.</p>
    </div>
    <a href="{{ route('nominate.category', $region['key']) }}">Make another nomination →</a>
  @elseif(!$program->isOpen('nominations'))
    <p class="nm-pending">{{ $program->phaseMessage('nominations') }}</p>
    <a href="{{ route('nominate.award', [$region['key'], $category->hashid]) }}">← Choose a different award</a>
  @else
    @if($errors->any())
      <div class="alert-box alert-error" role="alert">
        <b>Please correct the following:</b>
        <ul>
          @foreach(array_unique($errors->all()) as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
        If you attached documents, please attach them again.
      </div>
    @endif

    <form class="nm-form" method="POST" enctype="multipart/form-data"
      action="{{ route('nominate.store', [$region['key'], $category->hashid, $award->hashid]) }}">
      @csrf
      <div class="nm-trap" aria-hidden="true">
        <label for="nm-leave-blank">Leave this empty</label>
        <input type="text" id="nm-leave-blank" name="leave_blank" tabindex="-1" autocomplete="off" data-1p-ignore data-lpignore="true">
      </div>

      <fieldset>
        <legend>About you</legend>
        <div class="nm-field" role="radiogroup" aria-label="Who are you nominating?">
          <span class="nm-label">Who are you nominating? *</span>
          <label class="nm-check"><input type="radio" name="is_third_party" value="0" required @if(old('is_third_party') === '0') checked @endif> Myself, my team or my organisation</label>
          <label class="nm-check"><input type="radio" name="is_third_party" value="1" required @if(old('is_third_party') === '1') checked @endif> Someone else</label>
          @error('is_third_party')<p class="nm-error">{{ $message }}</p>@enderror
        </div>
        @include('contents.voter.nominate._field', ['name' => 'nominator_name', 'label' => 'Your name', 'required' => true, 'autocomplete' => 'name'])
        @include('contents.voter.nominate._field', ['name' => 'nominator_email', 'label' => 'Your email', 'type' => 'email', 'required' => true, 'autocomplete' => 'email'])
        @include('contents.voter.nominate._field', ['name' => 'nominator_phone', 'label' => 'Your phone number', 'type' => 'tel', 'max' => 50, 'autocomplete' => 'tel'])
      </fieldset>

      <fieldset>
        <legend>About the nominee</legend>
        @include('contents.voter.nominate._field', ['name' => 'nominee_name', 'label' => 'Nominee name', 'required' => true])
        <div class="nm-field">
          <label for="nominee_type">Nominee type *</label>
          <select id="nominee_type" name="nominee_type" required>
            <option value="">Select…</option>
            @foreach(\App\Models\NominationSubmission::TYPES as $option)
              <option value="{{ $option }}" @if(old('nominee_type') === $option) selected @endif>{{ ucfirst($option) }}</option>
            @endforeach
          </select>
          @error('nominee_type')<p class="nm-error">{{ $message }}</p>@enderror
        </div>
        @include('contents.voter.nominate._field', ['name' => 'nominee_designation', 'label' => 'Job title', 'hint' => 'Required for individuals.'])
        @include('contents.voter.nominate._field', ['name' => 'nominee_organisation', 'label' => 'Organisation', 'hint' => 'Required for individuals and teams.'])
        @include('contents.voter.nominate._field', ['name' => 'nominee_country', 'label' => 'Country', 'required' => true])
        @include('contents.voter.nominate._field', ['name' => 'nominee_email', 'label' => 'Nominee email', 'type' => 'email', 'hint' => 'Required when nominating someone else, so we can ask for their consent.'])
      </fieldset>

      <fieldset>
        <legend>The nomination</legend>
        @include('contents.voter.nominate._field', ['name' => 'profile_text', 'label' => 'Profile', 'type' => 'textarea', 'required' => true, 'max' => 3000, 'words' => 'up to 150 words', 'hint' => 'A short professional or organisational profile, up to 150 words.'])
        @include('contents.voter.nominate._field', ['name' => 'statement_text', 'label' => 'Nomination statement', 'type' => 'textarea', 'rows' => 14, 'required' => true, 'max' => 15000, 'words' => '500 to 800 words', 'hint' => 'Between 500 and 800 words, addressing the judging criteria.'])

        <div class="nm-field">
          <span class="nm-label">Measurable achievements *</span>
          <p class="nm-hint">At least three, for example results, percentages or milestones.</p>
          @for($i = 0; $i < 5; $i++)
            <textarea name="achievements[]" rows="2" maxlength="1000" aria-label="Achievement {{ $i + 1 }}" @if($i < 3) required @endif>{{ old("achievements.$i") }}</textarea>
          @endfor
          @error('achievements')<p class="nm-error">{{ $message }}</p>@enderror
        </div>

        <div class="nm-field">
          <label for="documents">Supporting documents</label>
          <p class="nm-hint">Up to three PDF, Word, JPG or PNG files, 5 MB each. Remove or anonymise sensitive details. Do not
            upload confidential customer data, privileged or classified documents without authorisation.</p>
          <input type="file" id="documents" name="documents[]" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
          @foreach(array_unique(\Illuminate\Support\Arr::flatten($errors->get('documents*'))) as $message)
            <p class="nm-error">{{ $message }}</p>
          @endforeach
        </div>

        @include('contents.voter.nominate._field', ['name' => 'conduct_disclosure', 'label' => 'Disclosures', 'type' => 'textarea', 'max' => 5000, 'hint' => 'Any material regulatory, legal or professional conduct matters involving the nominee. Leave blank if none.'])
      </fieldset>

      <fieldset>
        <legend>Declarations</legend>
        @foreach([
          'accuracy_declaration' => 'The information in this nomination is accurate and verifiable.',
          'privacy_declaration' => 'I agree to the personal information in this nomination being handled under the privacy policy.',
          'due_diligence_consent' => 'I agree to independent verification and due diligence, and to the published rules and terms.',
        ] as $name => $label)
          <label class="nm-check"><input type="checkbox" name="{{ $name }}" value="1" required @if(old($name)) checked @endif> {{ $label }}</label>
          @error($name)<p class="nm-error">{{ $message }}</p>@enderror
        @endforeach
        <p class="nm-hint">Read the <a href="{{ route('show_policy') }}" target="_blank" rel="noopener">privacy policy</a> and
          <a href="{{ route('show_tc') }}" target="_blank" rel="noopener">terms and conditions</a>.</p>
      </fieldset>

      <button type="submit" class="btn btn-gold" data-loading="Submitting…">Submit nomination →</button>
    </form>
  @endif
@endsection

@section('scripts')
  <script>
    document.querySelectorAll('[data-words]').forEach(function (field) {
      var counter = document.createElement('p');
      counter.className = 'nm-hint';
      field.after(counter);
      function update() {
        var words = (field.value.match(/\S+/g) || []).length;
        counter.textContent = words + (words === 1 ? ' word' : ' words') + ' (' + field.dataset.words + ')';
      }
      field.addEventListener('input', update);
      update();
    });

    var designation = document.getElementById('nominee_designation');
    if (designation) {
      var organisation = document.getElementById('nominee_organisation');
      var email = document.getElementById('nominee_email');
      var type = document.getElementById('nominee_type');
      var sync = function () {
        var third = document.querySelector('[name=is_third_party]:checked');
        designation.required = type.value === 'individual';
        organisation.required = type.value === 'individual' || type.value === 'team';
        email.required = !!third && third.value === '1';
      };
      document.querySelector('.nm-form').addEventListener('change', sync);
      sync();
    }
  </script>
@endsection

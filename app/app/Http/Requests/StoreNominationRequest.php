<?php

namespace App\Http\Requests;

use App\Models\NominationSubmission;
use App\Rules\WordCount;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreNominationRequest extends FormRequest
{
    public function authorize()
    {
        return true; // The cycle_open middleware checks the dates.
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'achievements' => array_values(array_filter(
                (array) $this->input('achievements', []),
                fn ($achievement) => $achievement !== null
            )),
        ]);
    }

    public function rules()
    {
        return [
            'is_third_party' => ['required', 'boolean'],

            'nominator_name' => ['required', 'string', 'max:191', 'not_regex:#(https?:|www\.)#i'],
            'nominator_email' => ['required', 'string', 'email', 'max:191'],
            'nominator_phone' => ['nullable', 'string', 'max:50'],

            'nominee_name' => ['required', 'string', 'max:191', 'not_regex:#(https?:|www\.)#i'],
            'nominee_type' => ['required', Rule::in(NominationSubmission::TYPES)],
            'nominee_designation' => ['nullable', 'required_if:nominee_type,individual', 'string', 'max:191'],
            'nominee_organisation' => ['nullable', 'required_unless:nominee_type,organisation', 'string', 'max:191'],
            'nominee_country' => ['required', 'string', 'max:191'],
            // Must differ from the nominator's, or they could confirm consent on the nominee's behalf.
            'nominee_email' => $this->boolean('is_third_party')
                ? ['required', 'string', 'email', 'max:191', 'different:nominator_email']
                : ['nullable'],

            'profile_text' => ['required', 'string', 'max:3000', new WordCount(1, 150)],
            'statement_text' => ['required', 'string', 'max:15000', new WordCount(500, 800)],
            'achievements' => ['required', 'array', 'min:3', 'max:5'],
            'achievements.*' => ['string', 'max:1000'],
            'documents' => ['nullable', 'array', 'max:3'],
            'documents.*' => ['file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
            'conduct_disclosure' => ['nullable', 'string', 'max:5000'],

            'accuracy_declaration' => ['accepted'],
            'privacy_declaration' => ['accepted'],
            'due_diligence_consent' => ['accepted'],
        ];
    }

    public function messages()
    {
        return [
            'is_third_party.required' => 'Tell us whether you are nominating yourself or someone else.',
            'nominee_designation.required_if' => 'Enter the nominee\'s job title.',
            'nominee_organisation.required_unless' => 'Enter the nominee\'s organisation.',
            'nominee_email.different' => 'The nominee\'s email must be different from yours, because we ask them to confirm the nomination.',
            'achievements.required' => 'Enter at least three measurable achievements.',
            'achievements.min' => 'Enter at least three measurable achievements.',
            'documents.max' => 'You can upload up to three documents.',
            'documents.*.mimes' => 'Documents must be PDF, Word, JPG or PNG files.',
            'documents.*.max' => 'Each document must be 5 MB or smaller.',
            'documents.*.uploaded' => 'A document failed to upload. Each must be 5 MB or smaller.',
            'accepted' => 'Please confirm the :attribute.',
        ];
    }

    public function attributes()
    {
        return [
            'nominator_name' => 'your name',
            'nominator_email' => 'your email',
            'nominator_phone' => 'your phone number',
            'nominee_name' => 'nominee name',
            'nominee_country' => 'country',
            'nominee_email' => 'nominee email',
            'profile_text' => 'profile',
            'statement_text' => 'nomination statement',
            'achievements.*' => 'achievement',
            'accuracy_declaration' => 'accuracy declaration',
            'privacy_declaration' => 'privacy declaration',
            'due_diligence_consent' => 'verification and rules declaration',
        ];
    }
}

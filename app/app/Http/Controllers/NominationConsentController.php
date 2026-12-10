<?php

namespace App\Http\Controllers;

use App\Models\NominationSubmission;
use App\Services\NominationConsentFlow;
use Illuminate\Http\Request;

class NominationConsentController extends Controller
{
    // Viewing never records an answer: email scanners open links automatically.
    public function show(Request $request, string $region, string $token)
    {
        $submission = $this->find($token);

        return response()->view('contents.voter.nominate.consent', [
            'private' => true,
            'region' => $request->attributes->get('resolved_region'),
            'submission' => $submission,
            'token' => $token,
            'accepted' => (bool) $submission->consent->third_party_consent_confirmed_at,
        ])->header('Referrer-Policy', 'no-referrer')->header('Cache-Control', 'no-store');
    }

    public function respond(Request $request, string $region, string $token)
    {
        $data = $request->validate(['answer' => ['required', 'in:accept,decline']]);
        $submission = $this->find($token);

        $data['answer'] === 'accept'
            ? NominationConsentFlow::accept($submission)
            : NominationConsentFlow::decline($submission);

        return redirect()->route('nominate.consent', [$region, $token]);
    }

    private function find(string $token): NominationSubmission
    {
        return NominationConsentFlow::find($token) ?? abort(404);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\AwardActivationHistory;
use App\Models\AwardProgram;
use App\Services\CycleWindows;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Vinkla\Hashids\Facades\Hashids;

class AwardProgramDatesController extends Controller
{
    public function edit(Request $request, $award_program)
    {
        return view('contents.admin.program_dates', [
            'award_program' => $award_program,
            'program' => $this->findProgram($award_program),
            'region' => $request->attributes->get('resolved_region'),
        ]);
    }

    public function update(Request $request, $award_program)
    {
        // Ids repeat across regions, so a tab left open through a region
        // switch would otherwise change another region's dates.
        $region = $request->attributes->get('resolved_region');
        if ($request->input('region') !== $region['key']) {
            return redirect()->route('award.programs')->with('danger', 'You have switched region since opening that page. Nothing was changed.');
        }

        $program = $this->findProgram($award_program);
        $data = $this->validated($request);

        // Logged first: award_programs is MyISAM in Africa and Europe, so its
        // update couldn't be rolled back if logging failed.
        AwardActivationHistory::create([
            'award_program_id' => $program->id,
            'action' => 'dates changed',
            'admin_id' => Auth::guard('admin')->id(),
            'reason' => $this->summary($data),
        ]);

        $program->forceFill($data)->save();
        CycleWindows::flush();

        return redirect()->route('award.program.dates', $award_program)->with('success', 'Dates saved.');
    }

    private function findProgram($hashid): AwardProgram
    {
        $program = AwardProgram::whereKey(Hashids::connection('awardProgram')->decode($hashid))->firstOrFail();
        abort_unless($program->hasCycle(), 404);

        return $program;
    }

    private function validated(Request $request): array
    {
        $rules = [];
        $labels = [];

        foreach (CycleWindows::PHASES as $phase) {
            $rules["{$phase}_opens_at"] = ['nullable', "required_with:{$phase}_closes_at", 'date_format:Y-m-d\TH:i'];
            $rules["{$phase}_closes_at"] = ['nullable', "required_with:{$phase}_opens_at", 'date_format:Y-m-d\TH:i'];
            $labels["{$phase}_opens_at"] = "{$phase} opening date";
            $labels["{$phase}_closes_at"] = "{$phase} closing date";
        }

        $validator = Validator::make($request->all(), $rules, [], $labels);

        $validator->after(function ($validator) use ($request, $labels) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            // Nominations, judging and voting run one after another, so every
            // date given must be later than the one before it.
            $previous = null;
            foreach ($labels as $field => $label) {
                if (!$request->input($field)) {
                    continue;
                }
                // Zero-padded, so these compare correctly as text.
                if ($previous && $request->input($field) <= $request->input($previous)) {
                    $validator->errors()->add($field, "The {$label} must be after the {$labels[$previous]}.");
                    return;
                }
                $previous = $field;
            }

            if ($request->boolean('dates_confirmed') && !$previous) {
                $validator->errors()->add('dates_confirmed', 'Enter at least one pair of dates before confirming.');
            }
        });

        $validator->validate();

        $data = ['dates_confirmed' => $request->boolean('dates_confirmed')];
        foreach (array_keys($labels) as $field) {
            $data[$field] = $request->input($field) ? str_replace('T', ' ', $request->input($field)) . ':00' : null;
        }

        return $data;
    }

    private function summary(array $data): string
    {
        $lines = array_map(fn ($phase) => ucfirst($phase) . ': ' . ($data["{$phase}_opens_at"]
            ? substr($data["{$phase}_opens_at"], 0, 16) . ' to ' . substr($data["{$phase}_closes_at"], 0, 16) . ' UTC'
            : 'not set'), CycleWindows::PHASES);

        $lines[] = $data['dates_confirmed'] ? 'Confirmed' : 'Not confirmed';

        return implode("\n", $lines);
    }
}

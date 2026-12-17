<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNominationRequest;
use App\Models\Award;
use App\Models\AwardProgram;
use App\Models\Category;
use App\Models\NominationSubmission;
use App\Services\NominationConsentFlow;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Vinkla\Hashids\Facades\Hashids;

class NominationController extends Controller
{
    // Looked up by name, not status: the 2027 program stays inactive until cutover.
    public const PROGRAM_NAME = 'GRCFinCrimeAwards2027';

    public function chooseRegion()
    {
        return view('contents.voter.nominate.choose_region', ['step' => 1, 'regions' => config('regions', [])]);
    }

    public function chooseCategory(Request $request)
    {
        $categories = $this->program()->categories()->with('sectors')->orderBy('id')->get();

        foreach ($categories as $category) {
            $category->hashid = Hashids::connection('category')->encode($category->id);
            $category->awards_count = $category->sectors->sum(fn ($sector) => $sector->awards->count());
        }

        return view('contents.voter.nominate.choose_category', [
            'step' => 2,
            'region' => $request->attributes->get('resolved_region'),
            'categories' => $categories,
        ]);
    }

    public function chooseAward(Request $request, string $region, string $category)
    {
        $category = $this->findCategory($category);

        $awards = $this->awardsIn($category)->with('rubricCriteria')->orderBy('code')->get();

        foreach ($awards as $award) {
            $award->hashid = Hashids::connection('award')->encode($award->id);
        }

        return view('contents.voter.nominate.choose_award', [
            'step' => 3,
            'region' => $request->attributes->get('resolved_region'),
            'category' => $category,
            'awards' => $awards,
        ]);
    }

    public function startSubmission(Request $request, string $region, string $category, string $award)
    {
        $hashid = $award;
        $category = $this->findCategory($category);
        $award = $this->awardsIn($category)->findOrFail($this->decode('award', $hashid));
        $award->hashid = $hashid;

        return view('contents.voter.nominate.start_submission', [
            'step' => 4,
            'region' => $request->attributes->get('resolved_region'),
            'category' => $category,
            'award' => $award,
            'program' => $this->program(),
        ]);
    }

    public function storeSubmission(StoreNominationRequest $request, string $region, string $category, string $award)
    {
        $award = $this->awardsIn($this->findCategory($category))->findOrFail($this->decode('award', $award));
        $data = $request->validated();

        // Hidden field, normally filled in only by bots. Browser autofill can do it
        // too, so the nomination is kept and marked, never dropped.
        $possibleSpam = $request->filled('leave_blank');

        $duplicate = NominationSubmission::where('award_id', $award->id)
            ->where('nominee_name', $data['nominee_name'])
            ->where('nominator_email', $data['nominator_email'])
            ->where('status', '!=', 'rejected')
            ->exists();

        if ($duplicate) {
            return back()->withInput()->withErrors(['nominee_name' => 'You have already nominated this nominee for this award.']);
        }

        $disk = Storage::disk(config('nominations.documents_disk'));
        $stored = [];

        try {
            foreach ($request->file('documents', []) as $file) {
                $stored[] = [
                    'path' => $disk->putFile("nominations/{$region}", $file),
                    'original_filename' => mb_substr($file->getClientOriginalName(), 0, 191),
                    'sort_order' => count($stored),
                ];
            }

            $submission = DB::transaction(function () use ($data, $award, $stored, $possibleSpam) {
                $thirdParty = (bool) $data['is_third_party'];

                $submission = NominationSubmission::create(array_merge(
                    Arr::only($data, [
                        'nominator_name', 'nominator_email', 'nominator_phone',
                        'nominee_name', 'nominee_type', 'nominee_designation', 'nominee_organisation', 'nominee_country',
                        'profile_text', 'statement_text', 'conduct_disclosure',
                    ]),
                    [
                        'award_program_id' => $award->award_program_id,
                        'category_id' => $award->sector->category_id,
                        'sector_id' => $award->sector_id,
                        'award_id' => $award->id,
                        'is_third_party' => $thirdParty,
                        'nominee_email' => $thirdParty ? $data['nominee_email'] : null,
                        'status' => $thirdParty ? 'pending_consent' : 'pending',
                        'submitted_at' => now(),
                        'review_note' => $possibleSpam ? NominationSubmission::SPAM_NOTE : null,
                    ]
                ));

                foreach ($data['achievements'] as $i => $description) {
                    $submission->achievements()->create(['description' => $description, 'sort_order' => $i]);
                }

                $submission->documents()->createMany($stored);

                $submission->consent()->create([
                    'accuracy_declaration' => true,
                    'privacy_declaration' => true,
                    'due_diligence_consent' => true,
                    'declared_at' => now(),
                ]);

                return $submission;
            });
        } catch (\Throwable $e) {
            $disk->delete(array_column($stored, 'path'));
            throw $e;
        }

        // A bot could name anyone as the nominee, so an admin sends this one by hand.
        if ($submission->is_third_party && !$possibleSpam) {
            NominationConsentFlow::send($submission, $request->attributes->get('resolved_region'));
        }

        return redirect()
            ->route('nominate.submission', [$region, $category, Hashids::connection('award')->encode($award->id)])
            ->with('nomination_submitted', true);
    }

    private function program(): AwardProgram
    {
        return AwardProgram::where('name', self::PROGRAM_NAME)->firstOrFail();
    }

    private function findCategory(string $hashid): Category
    {
        $category = $this->program()->categories()->findOrFail($this->decode('category', $hashid));
        $category->hashid = $hashid;

        return $category;
    }

    private function awardsIn(Category $category)
    {
        return Award::where('award_program_id', $category->award_program_id)
            ->whereIn('sector_id', $category->sectors->pluck('id'));
    }

    private function decode(string $connection, string $hashid): int
    {
        $ids = Hashids::connection($connection)->decode($hashid);

        abort_if(empty($ids), 404);

        return $ids[0];
    }
}

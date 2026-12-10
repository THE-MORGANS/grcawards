<?php

namespace App\Http\Controllers;

use App\Models\Award;
use App\Models\AwardProgram;
use App\Models\Category;
use Illuminate\Http\Request;
use Vinkla\Hashids\Facades\Hashids;

class NominationController extends Controller
{
    // Looked up by name, not status: the 2027 program stays inactive until cutover.
    private const PROGRAM_NAME = 'GRCFinCrimeAwards2027';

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
        $category = $this->findCategory($category);
        $award = $this->awardsIn($category)->findOrFail($this->decode('award', $award));

        return view('contents.voter.nominate.start_submission', [
            'step' => 4,
            'region' => $request->attributes->get('resolved_region'),
            'category' => $category,
            'award' => $award,
        ]);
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

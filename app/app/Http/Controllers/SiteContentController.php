<?php

namespace App\Http\Controllers;

use App\Models\AwardProgram;
use App\Models\Category;
use App\Services\CycleWindows;

class SiteContentController extends Controller
{
    private const COVERAGE = [
        'africa' => 'African countries',
        'europe' => 'The UK, the EU and wider Europe',
        'middle_east_apac' => 'The Middle East; Central, South, East and Southeast Asia; and Oceania',
        'americas' => 'North, Central and South America, and the Caribbean',
    ];

    public function history()
    {
        return view('contents.voter.pages.history');
    }

    public function founder()
    {
        abort_unless(config('site.founder_page_published'), 404);

        return view('contents.voter.pages.founder');
    }

    public function categories()
    {
        return view('contents.voter.pages.categories', ['categories' => $this->catalogue(null)]);
    }

    public function guidelines()
    {
        return view('contents.voter.pages.guidelines');
    }

    public function exhibition()
    {
        return view('contents.voter.pages.exhibition');
    }

    public function regions()
    {
        return view('contents.voter.pages.regions', [
            'regions' => config('regions'),
            'coverage' => self::COVERAGE,
        ]);
    }

    public function region(string $region)
    {
        $region = collect(config('regions'))->firstWhere('key', $region);
        abort_unless($region, 404);

        return view('contents.voter.pages.region', [
            'region' => $region,
            'coverage' => self::COVERAGE[$region['key']] ?? '',
            'categories' => $this->catalogue($region['connection']),
            'program' => CycleWindows::regionProgram($region),
            'seoTitle' => $region['label'] . ' GRC & Financial Crime Prevention Awards & Summit',
            'seoDescription' => 'The ' . $region['label'] . ' edition of the GRC & Financial Crime Prevention Awards & Summit: award categories, nominations, winners and partnership opportunities.',
        ]);
    }

    /**
     * Empty if the region's database can't be reached, so the page still opens.
     */
    private function catalogue(?string $connection)
    {
        try {
            $program = AwardProgram::on($connection)->where('name', NominationController::PROGRAM_NAME)->first();

            return $program
                ? Category::on($connection)->where('award_program_id', $program->id)->with('sectors')->orderBy('id')->get()
                : collect();
        } catch (\Throwable $e) {
            report($e);

            return collect();
        }
    }
}

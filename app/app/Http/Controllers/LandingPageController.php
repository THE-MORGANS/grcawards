<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sector;
use App\Models\AwardProgram;
use Illuminate\Support\Facades\Mail;
use App\Mail\GrcRegister;
use App\Models\Category;
use Illuminate\Support\Facades\Validator;
use App\Models\Judge;
use Illuminate\Support\Facades\Session;
use Vinkla\Hashids\Facades\Hashids;
use App\Models\Award;
use App\Models\BoardMembers;
use App\Models\CustomAwardNominee;
use Illuminate\Support\Facades\DB;
use App\Models\Gallery;
use App\Models\SummitRegistration;
use App\Services\AwardEligibilityEvaluator;
use Illuminate\Support\Facades\Auth;

class LandingPageController extends Controller
{

    public function showLandingIndex()
    {

        $judges = Judge::where('award_program_id', 5)->inRandomOrder()->get();
        return view('contents.voter.index')->with(['judges'=>$judges]);
    }

    public function showAboutTheAward()
    {
        
        return view('contents.voter.about_the_award');
    }

    public function showSectorsAndCategories()
    {  

        $current_award_program = AwardProgram::where('status', 1)->latest()->first();
        $categories = Category::where('award_program_id', $current_award_program->id)->get();

        foreach($categories as $category){
            $category->hashid = Hashids::connection('category')->encode($category->id);
            $category->sectors;
            foreach($category->sectors as $sector){
                $sector->awards;
                foreach($sector->awards as $award){
                    $award->hashid = Hashids::connection('award')->encode($award->id);
                }
                $sector->nominees;
            }
        }
        return view('contents.voter.sectors_categories')->with(['categories'=>$categories]);
    }

    public function showTheOrganizers()
    {
        return view('contents.voter.organizers');
    }

    public function showContactUs()
    {
        return view('contents.voter.contact');
    }

    public function showVote(Request $req, $categories_id = null)
    {  
        // return back();
       
        $current_award_program = AwardProgram::where('status', 1)->latest()->first();
        $categories = Category::where(['award_program_id' => $current_award_program->id])->simplePaginate(1);
       foreach($categories  as $category){
        $category->hashid = Hashids::connection('category')->encode($category->id);
        // $sector = Sector::where(['category_id' => $category->id])->get();
        foreach($category->sectors as $sectors){
            $sectors->hashid = Hashids::connection('sector')->encode($sectors->id);
        foreach($sectors->awards as $sec){
            $sec->hashid = Hashids::connection('award')->encode($sec->id);
        }
    } 
    }




        // foreach($categories as $category){
           
            // foreach($category->sectors as $sector){
            //     $sector->hashid = Hashids::connection('sector')->encode($sector->id);
            // }
        // }

        // dd($category);
        return view('contents.voter.vote')->with(['categories'=>$categories]);
    }

    public function AddNewNominee(Request $req)
    {
        $award_id_decoded = Hashids::connection('award')->decode($req->awards_id);
        
        if (empty($award_id_decoded)) {
            Session::flash('error', 'Invalid award selection.');
            return back();
        }

        $award_id = $award_id_decoded[0];
        $award = Award::find($award_id);

        if($award)
        {
            $sector = $award->sector;
            
            // Check for duplicates in the SECTOR (case-insensitive)
            $existing_nominee = \App\Models\Nominee::where('sector_id', $sector->id)
                ->where('name', 'LIKE', $req->nominee_name)
                ->first();

            if ($existing_nominee) {
                // Check if this award is already in the award_ids array
                $award_ids = json_decode($existing_nominee->award_ids, true) ?? [];
                if (in_array($award_id, $award_ids)) {
                    Session::flash('error', 'This nominee is already listed for this award.');
                    return back();
                }

                // Phase 4 rule: a nominee may appear on at most 3 awards within
                // one award program/region cycle (Nominee::award_ids is a single
                // JSON array per nominee row, already scoped to one
                // award_program_id, so its length IS the per-region count).
                if (count($award_ids) >= 3) {
                    Session::flash('error', 'This nominee is already nominated for the maximum of 3 awards.');
                    return back();
                }

                // Append new award_id to existing nominee
                $award_ids[] = $award_id;
                $existing_nominee->award_ids = json_encode($award_ids);
                $existing_nominee->save();

                Session::flash('msg', 'Nominee added to this award program successfully!');
                return back();
            }

            // Create new Official Nominee
            \App\Models\Nominee::create([
                'name' => $req->nominee_name,
                'sector_id' => $sector->id,
                'award_program_id' => $award->award_program_id,
                'award_ids' => json_encode([$award_id])
            ]);

            Session::flash('msg', 'New nominee added to the official list successfully!');
            return back();
        }

        Session::flash('error', 'Award not found.');
        return back();
    }

    public function showJudges(){
        $award_program = AwardProgram::where('status', 1)->first();
        $judges = Judge::where('award_program_id',$award_program->id)->inRandomOrder()->get();
        foreach($judges as $judge){
            $judge->hashid = Hashids::connection('email')->encode($judge->id);
        } 

        return view('contents.voter.meet_judges')->with(['judges'=>$judges]);
    }

    public function showJudgingProcess()
    {
        return view('contents.voter.judging_process');
    }

    public function showSponsors()
    {
        return view('contents.voter.sponsors');
    }

    public function showFaqs()
    {
        return view('contents.voter.faqs');
    }

    public function showPolicy()
    {
        return view('contents.voter.privacy_policy');
    }
    public function showTc()
    {
        return view('contents.voter.t_c');
    }

    public function showPress()
    {
        return view('contents.voter.press_announcements');
    }

    public function showShortlistedNominees(){
        return view('contents.voter.shortlisted_nominees');
    }

    public function showWinners(){
        return view('contents.voter.winners');
    }
    public function showWinners2022(){
        return view('contents.voter.winners2');
    }
    public function showWinners2023(){
        return view('contents.voter.winners3');
    }
    public function showWinners2024(){
        return view('contents.voter.winners4');
    }
    public function showWinners2025(){
        return view('contents.voter.winners5');
    }
    public function showPicturesCategories(){
        $awardPrograms = [];
        $award_programs = AwardProgram::all();
        foreach($award_programs as $award_program){
            if($award_program->id == 5) continue;
            $gallery = Gallery::where(['award_program_id'=> $award_program->id,'type'=> 'image' ])->inRandomOrder()->limit(1)->first();
            $award_program->hashid = Hashids::connection('awardProgram')->encode($award_program->id);
            if ($gallery->count() > 0){
                $award_program->random_gallery = $gallery;
                $awardProgram = $award_program;
                
                array_push($awardPrograms, $awardProgram);
            }
        }
        // return response()->json($awardPrograms);
        return view('contents.voter.pictures_categories', ['award_programs' => $awardPrograms]);
    }

    public function showPictures($award_program){
        $award_program_id = Hashids::connection('awardProgram')->decode($award_program)[0];
        $award_program = AwardProgram::where('id', $award_program_id)->first();
        // $gallery = Gallery::where('award_program_id', $award_program->id)->get();
        $award_program->gallery;
        // return response()->json($award_program);
        return view('contents.voter.pictures')->with(['award_program' => $award_program]);
    }

    public function showSummitWGRC2026(){
        return view('contents.voter.summit_wgrc_2026');
    }

     public function showSummitMidYear2026(){
        return view('contents.voter.summit_mid_year_2026');
    }

    // lusaka 2026 START ########################
    public function showSummitLusaka2026(){
        $isEarlyBird = now()->between('2026-03-02 00:00:00', '2026-03-15 23:59:59');
        return view('contents.voter.lusaka_summit.summit_lusaka_2026', compact('isEarlyBird'));
    }
    public function showSummitLusaka2026Register(){
        $isEarlyBird = now()->between('2026-03-02 00:00:00', '2026-03-15 23:59:59');
        return view('contents.voter.lusaka_summit.summit_lusaka_2026_register', compact('isEarlyBird'));
    }
    public function showSummitLusaka2026Payment(){
        $isEarlyBird = now()->between('2026-03-02 00:00:00', '2026-03-15 23:59:59');
        return view('contents.voter.lusaka_summit.summit_lusaka_2026_payment', [
            'stripe_key' => env('STRIPE_KEY'),
            'isEarlyBird' => $isEarlyBird
        ]);
    }
    // lusaka 2026 END ########################

    public function showSummit(){
        return view('contents.voter.summit');
    } 
    public function showSummit2022(){
        return view('contents.voter.summit_2022');
    }
    public function showSummit2023(){
        return view('contents.voter.summit_2023');
    }
    public function showSummit2024(){
        return view('contents.voter.summit_2024');
    }
 
    public function Programme(){
        return view('contents.voter.programme');
    }

    

    public function SummitRegister(){
        return view('contents.voter.form_register');
    }

    public function SubmitRegisterForm(Request $req){

    
            $valid = validator::make($req->all(), [
                'first_name' => 'required',
                'last_name' => 'required',
                'email' => 'required|unique:summit_registrations',
                'phone' => 'required',
                'company' => 'required',

            ]);
          //  dd($valid->errors());
            if($valid->fails()){
                Session::flash('msg',$valid->errors()->first());
                return back()->withErrors($valid->errors())->withInput($req->all());
            }

            try{

          DB::beginTransaction();

            $data = [
                'first_name' => $req->first_name,
                'last_name' => $req->last_name,
                'email' => $req->email,
                'phone' => $req->phone,
                'company' => $req->company,
                'role' => $req->role,
                'award' =>$req->award,
                'reason' => $req->reason,
                'about_us' => $req->about_us,
                'expectation' =>  $req->expectation,
                'speaker' =>  $req->speaker,
            ];


            SummitRegistration::create($data);
            DB::commit();
            if($data){
                //  Mail::to(['festus.uwabor@morgansconsortium.com', 'michael.ozoudeh@morgansconsortium.com'])->send(new GrcRegister($data));
                Session::flash('msg','Registration Completed Successfully');
                return back();
            }

        }catch(\Exception $e){
        DB::rollback();
        Session::flash('msg','Somethin went wrong, try again!');
        return back()->withErrors($valid->errors())->withInput($req->all());
        }
        return back()->withErrors($valid->errors())->withInput($req->all());
          
    }


    public function showAboutUKAwards()
    {
        return view('contents.voter.grc_uk');
    }

    public function showEditionAfrica()
    {
        return view('contents.voter.edition_africa');
    }

    public function showEventSpeakers()
    {
        return view('contents.voter.speakers_nairobi_2026');
    }

    /**
     * Early bird promo: USD 115 / KES 15,000 instead of the standard USD 250
     * / KES 32,500, until 31 Oct 2026 (inclusive). Date-gated here rather than
     * in the view so the page reverts to standard pricing on its own once the
     * promo ends — no follow-up edit needed.
     */
    public function showTickets()
    {
        $promoEndsAt = \Illuminate\Support\Carbon::create(2026, 10, 31, 23, 59, 59);

        return view('contents.voter.tickets', [
            'promoActive' => now()->lte($promoEndsAt),
        ]);
    }

    public function showPastWinners()
    {
        return view('contents.voter.past_winners');
    }

    /**
     * Public "All Winners" page — a year-by-year, category > sector > award
     * breakdown of every past edition's winners (2021-2025), consolidated
     * from the old per-year static pages (winners.blade.php...winners5.blade.php)
     * into config('all_winners'), plus the live 2026 results once judging
     * has closed (see liveWinners() below).
     */
    public function showAllWinners()
    {
        $years = config('all_winners', []);
        krsort($years);

        $liveRegions = array_map(
            fn ($region) => $this->liveWinners($region['key'], $region['label'], $region['connection']),
            config('regions', [])
        );

        return view('contents.voter.all_winners', [
            'years' => $years,
            'liveRegions' => $liveRegions,
        ]);
    }

    /**
     * Live winners for the current edition, for one region — the exact same
     * AwardEligibilityEvaluator::evaluate() ranking and business rules
     * (judges' avg x 75% + public vote share x 25%, AwardDemotion overrides
     * replayed, 70% judging threshold / 3-nominee minimum withholding) that
     * the admin Award Winners page (AwardWinnerController) uses, so this
     * can never disagree with what the admin sees for that nominee's own
     * database. Region = database connection, not a column, exactly like
     * buildRegionData()/showTopNominees() above. The full region list
     * (key/label/connection) lives in config('regions') — there is no
     * separate admin Award Winners UI for the non-default regions, but the
     * underlying evaluator is already region-aware (it always scores
     * against whichever connection the $award itself was fetched on), so
     * this is safe to surface here too. If a region's connection is
     * unreachable or has no active award program, that tab's categories
     * list is simply empty — it never breaks any other region.
     */
    private function liveWinners($key, $label, $connection)
    {
        try {
            $award_program = AwardProgram::on($connection)->where('status', 1)->latest()->first();
        } catch (\Throwable $e) {
            $award_program = null;
        }

        $categories = $award_program
            ? Category::on($connection)->where('award_program_id', $award_program->id)->get()
            : collect();

        $out = [];
        foreach ($categories as $category) {
            $sectorsOut = [];

            foreach ($category->sectors as $sector) {
                $awardsOut = [];

                foreach ($sector->awards as $award) {
                    $evaluated = AwardEligibilityEvaluator::evaluate($award);
                    $results = $evaluated['results'];
                    if ($results->isEmpty()) {
                        continue;
                    }

                    // Withheld awards still appear (there WERE nominees, they just
                    // didn't clear the bar) — explicitly flagged rather than quietly
                    // showing whoever happened to score highest as "the winner".
                    $awardsOut[] = [
                        'award' => $award->name,
                        'winners' => $evaluated['withheld']
                            ? [['name' => 'Award Withheld This Cycle', 'image' => '', 'withheld' => true]]
                            : [['name' => $results->first()['nominee_name'], 'image' => '']],
                    ];
                }

                if (!empty($awardsOut)) {
                    $sectorsOut[] = ['sector' => $sector->name, 'awards' => $awardsOut];
                }
            }

            if (!empty($sectorsOut)) {
                $out[] = ['category' => $category->name, 'sectors' => $sectorsOut];
            }
        }

        return ['key' => $key, 'label' => $label, 'categories' => $out];
    }

    public function CodeOfConduct()
    {
        return view('contents.voter.code_of_conduct');
    }

    public function BoardMembers()
    {
        return view('contents.voter.board_members')
        ->with('boards', BoardMembers::get());
    }

    public function VisionMission()
    {
        return view('contents.voter.vision');
    }

    /**
     * Public "Top 3 Finalists" page, split by region. The top 3 per award are
     * the exact same top 3 the admin Award Winners page computes —
     * AwardEligibilityEvaluator's Overall Score = (Judges' Avg/10 x 75%) +
     * (Public Vote Share x 25%) — not a separate public-votes-only
     * leaderboard. Both pages now share one calculation so they can never
     * disagree.
     *
     * The set of 3 names is shown, but NOT their order: rank 1 in this
     * calculation is the actual pending winner, and the site's own process
     * (see the home page timeline, stage 04) promises the winner is revealed
     * for the first time at the Gala — publishing the order here would spoil
     * that. Names are listed alphabetically instead. Ties at the 3rd-place
     * score are all included rather than arbitrarily cut.
     *
     * Region = database connection, not a column. The full region list
     * (key/label/connection) lives in config('regions'). If any one
     * region's connection is unreachable or empty, that tab just shows no
     * results — it never breaks any other region.
     */
    public function showTopNominees()
    {
        $regions = array_map(
            fn ($region) => $this->buildRegionData($region['key'], $region['label'], $region['connection']),
            config('regions', [])
        );

        return view('contents.voter.top_nominees')->with([
            'regions' => $regions,
        ]);
    }

    /**
     * Categories/sectors/awards/top-3 for one region, all fetched on the
     * given database connection ($connection = null means the default
     * connection). Hashids are per-region-prefixed in the view (raw IDs can
     * collide across two independent databases), so only the raw hashid is
     * built here.
     */
    private function buildRegionData($key, $label, $connection)
    {
        try {
            $award_program = AwardProgram::on($connection)->where('status', 1)->latest()->first();
        } catch (\Throwable $e) {
            $award_program = null;
        }

        $categories = $award_program
            ? Category::on($connection)->where('award_program_id', $award_program->id)->get()
            : collect();

        foreach ($categories as $category) {
            $category->hashid = Hashids::connection('category')->encode($category->id);

            foreach ($category->sectors as $sector) {
                $sector->hashid = Hashids::connection('sector')->encode($sector->id);

                foreach ($sector->awards as $award) {
                    $award->hashid = Hashids::connection('award')->encode($award->id);

                    $evaluated = AwardEligibilityEvaluator::evaluate($award);
                    $award->withheld = $evaluated['withheld'];
                    $award->top_nominees = $this->topThreeFinalists($evaluated['results']);
                }
            }
        }

        return [
            'key' => $key,
            'label' => $label,
            'award_program' => $award_program,
            'categories' => $categories,
        ];
    }

    /**
     * The top 3 nominees for an award by the evaluator's overall score
     * (ties at the cutoff included), names only, alphabetical order.
     * Takes the already-evaluated results Collection (from
     * AwardEligibilityEvaluator::evaluate()) rather than the Award itself,
     * so buildRegionData() only evaluates each award once.
     */
    private function topThreeFinalists($results)
    {
        $results = $results
            ->filter(fn ($r) => $r['overall'] > 0)
            ->values();

        if ($results->isEmpty()) {
            return collect();
        }

        $thirdPlaceScore = $results->slice(0, 3)->last()['overall'];

        return $results
            ->filter(fn ($r) => $r['overall'] >= $thirdPlaceScore)
            ->pluck('nominee_name')
            ->sort()
            ->values();
    }
}

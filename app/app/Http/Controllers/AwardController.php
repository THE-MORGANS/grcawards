<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Vinkla\Hashids\Facades\Hashids;
use App\Models\AwardProgram;
use App\Models\Category;
use App\Models\Award;
use App\Models\NominationSubmission;
use App\Models\Nominee;
use App\Models\Sector;
use App\Models\Vote;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class AwardController extends Controller
{
    
    public function getAwards(Request $request, $award_program)
    {

        $award_program_id = Hashids::connection('awardProgram')->decode($award_program)[0];
        if (isset($award_program_id)){
            $categories = Category::where('award_program_id', $award_program_id)->get();
       $sectors_array=[];
       $awards_array = [];
        foreach ($categories as $category){ 
                    $category->hashid = Hashids::connection('category')->encode($category->id);
            // $category->sectors;
            foreach($category->sectors as $sector){
                $sector->hashid = Hashids::connection('sector')->encode($sector->id);
                // $sector->awards;
                foreach($sector->awards as $award){
                $award->hashid = Hashids::connection('award')->encode($award->id);
                }
            }
            }

        return view('contents.admin.awards')->with(['categories' => $categories,'award_program'=>$award_program, 'currentYear' => AwardProgram::find($award_program_id)]);
        }
            $request->session()->flash('danger', 'Could not find the data requested');
            return redirect()->back();
    }

    
    public function addAward(Request $request, $award_program)
    {
        $request->validate([
            'sector_name' => ['required', 'string'],
            'category_name' => ['required', 'string'],
            'award_description' => ['required', 'string'],
            'award_criteria' => ['required', 'string'],
            "award_name"    => ['required', 'string', 'max:191'],
            'award_code' => $this->codeRules(Hashids::connection('awardProgram')->decode($award_program)[0] ?? 0),
        ]);

        $award_program_id = Hashids::connection('awardProgram')->decode($award_program);

        // $sector_id = Hashids::connection('sector')->decode($request->sector_name);

        if (isset($award_program_id[0]) && AwardProgram::where('id', $award_program_id[0])->exists()){
            
                $award = new Award;
                // $award->category_id = Hashids::connection('category')->decode($request->category_name)[0];
                $award->sector_id = Hashids::connection('sector')->decode($request->sector_name)[0];
                $award->name = $request->award_name;
                $award->description = $request->award_description;
                $award->criteria = $request->award_criteria;
                $award->award_program_id = $award_program_id[0];
                $award->code = $request->award_code;
                $award->is_judges_only = $request->boolean('is_judges_only');
                // Africa and Europe only: required there, with no default.
                if (Schema::hasColumn('awards', 'has_nominees')) {
                    $award->has_nominees = 0;
                }
                $award->save();
    
            if ($request->ajax()){
                return response()->json(['data'=>[$award, $award_program]]);
            }else{
                $request->session()->flash('success', 'Awards added successfully to categories');
                return redirect()->route('admin.show_awards', $award_program);
            }
        }else{
            $request->session()->flash('danger', 'Could not get the data requested');
            return redirect()->back();
        }
    }
     
    public function updateAward(Request $request, $award_program, $award)
    {
        $program_id = Hashids::connection('awardProgram')->decode($award_program);
        $award = Award::where('award_program_id', $program_id)->whereKey(Hashids::connection('award')->decode($award))->firstOrFail();

        $data = $request->validateWithBag('editAward', [
            'edit_sector' => ['required', 'string'],
            'edit_code' => $this->codeRules($award->award_program_id, $award->id),
            'edit_name' => ['required', 'string', 'max:191'],
            'edit_description' => ['required', 'string'],
            'edit_criteria' => ['nullable', 'string'],
        ], [], [
            'edit_code' => 'award code',
            'edit_name' => 'award name',
            'edit_description' => 'award description',
        ]);

        $sector = Sector::where('award_program_id', $program_id)->whereKey(Hashids::connection('sector')->decode($data['edit_sector']))->firstOrFail();

        // Nominees and nominations are stored per sector, so moving the award would orphan them.
        if ($sector->id != $award->sector_id && $this->isInUse($award)) {
            return redirect()->route('admin.show_awards', $award_program)
                ->with('danger', 'This award already has nominees, so it cannot be moved to another sector.');
        }

        $award->sector_id = $sector->id;
        $award->code = $data['edit_code'] ?? null;
        $award->name = $data['edit_name'];
        $award->description = $data['edit_description'];
        $award->criteria = $data['edit_criteria'] ?? null;
        $award->is_judges_only = $request->boolean('edit_is_judges_only');
        $award->save();

        return redirect()->route('admin.show_awards', $award_program)->with('success', 'Award updated successfully');
    }

    private function codeRules(int $programId, ?int $ignoreId = null): array
    {
        return ['nullable', 'string', 'max:20', Rule::unique('awards', 'code')->where('award_program_id', $programId)->ignore($ignoreId)];
    }

    private function isInUse(Award $award): bool
    {
        return NominationSubmission::where('award_id', $award->id)->exists()
            || Nominee::where('award_program_id', $award->award_program_id)->pluck('award_ids')
                ->contains(fn ($ids) => in_array($award->id, json_decode($ids, true) ?? []));
    }

    public function deleteAward(Request $request, $award_program, $award)
    {
        $award_id = Hashids::connection('award')->decode($award)[0] ?? null;

        if ($temp_award = Award::where('id', $award_id)->first()) {
            if ($this->isInUse($temp_award) || Vote::where('award_id', $temp_award->id)->exists()) {
                return redirect()->route('admin.show_awards', $award_program)
                    ->with('danger', 'This award already has nominees or votes, so it cannot be deleted.');
            }
            $temp_award->delete();
            $request->session()->flash('success', 'Award deleted successfully');
            return redirect()->route('admin.show_awards',$award_program);
        }

        $request->session()->flash('danger', 'Could not find the data requested');
        return redirect()->back();
    }
    
}

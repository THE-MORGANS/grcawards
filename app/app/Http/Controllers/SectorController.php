<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Vinkla\Hashids\Facades\Hashids;
use App\Models\AwardProgram;
use App\Models\Sector;
use App\Models\Category;
use App\Models\NominationSubmission;

class SectorController extends Controller
{

    public function getSectors(Request $request, $award_program)
    {
        $award_program_id = Hashids::connection('awardProgram')->decode($award_program);
        // dd($award_program_id[0]);
        if (isset($award_program_id[0])) {
            $categories = Category::where('award_program_id', $award_program_id[0])->get();
            // $sectors = Sector::where('award_program_id', $award_program_id[0])->get();

            foreach ($categories as $category) {
                $category->hashid = Hashids::connection('category')->encode($category->id);
                $category->sectors;
                foreach ($category->sectors as $sector) {
                    $sector->hashid = Hashids::connection('sector')->encode($sector->id);
                }
            }
            
            return view('contents.admin.sectors')->with(['categories' => $categories, 'award_program' => $award_program, 'currentYear' => AwardProgram::find($award_program_id[0])]);
        }
        $request->session()->flash('danger', 'Could not find the data requested');
        return redirect()->back();
    }

    


    public function addSector(Request $request, $award_program)
    {
        $request->validate([
            'category_name' => ['required','string'],
            'selected_sectors' => ['required', 'array', 'min:1'],
        ]);

        $award_program_id = Hashids::connection('awardProgram')->decode($award_program);

        // $sector_id = Hashids::connection('sector')->decode($request->sector_name);

        if (isset($award_program_id[0]) && AwardProgram::where('id', $award_program_id[0])->exists()) {
            foreach ($request->selected_sectors as $selected_sector) {
                $sector = new Sector;
                $sector->name = $selected_sector;
                $sector->award_program_id = $award_program_id[0];
                $sector->category_id = Hashids::connection('category')->decode($request->category_name)[0];
                $sector->save();
            }

            if ($request->ajax()) {
                return response()->json(['data' => [$sector, $award_program]]);
            } else {
                $request->session()->flash('success', 'Sector added successfully to sectors');
                return redirect()->route('admin.show_sectors', $award_program);
            }
        } else {
            $request->session()->flash('danger', 'Could not get the data requested');
            return redirect()->back();
        }
    }

    public function updateSector(Request $request, $award_program, $sector)
    {
        $data = $request->validateWithBag('editSector', [
            'edit_sector_name' => ['required', 'string', 'max:191'],
            'edit_category' => ['required', 'string'],
        ]);

        $program_id = Hashids::connection('awardProgram')->decode($award_program);
        $sector = Sector::where('award_program_id', $program_id)->whereKey(Hashids::connection('sector')->decode($sector))->firstOrFail();
        $category = Category::where('award_program_id', $program_id)->whereKey(Hashids::connection('category')->decode($data['edit_category']))->firstOrFail();

        // Nominations store the category they were made under.
        if ($category->id != $sector->category_id && NominationSubmission::where('sector_id', $sector->id)->exists()) {
            return redirect()->route('admin.show_sectors', $award_program)
                ->with('danger', 'This sector already has nominations, so it cannot be moved to another category.');
        }

        $sector->name = $data['edit_sector_name'];
        $sector->category_id = $category->id;
        $sector->save();

        return redirect()->route('admin.show_sectors', $award_program)->with('success', 'Sector updated successfully');
    }

    public function deleteSector(Request $request, $award_program, $sector)
    {
        $sector_id = Hashids::connection('sector')->decode($sector)[0] ?? null;

        if ($temp_sect = Sector::where('id', $sector_id)->first()) {
            if ($temp_sect->awards()->exists()) {
                return redirect()->route('admin.show_sectors', $award_program)
                    ->with('danger', 'This sector still has awards. Move or delete them first.');
            }
            $temp_sect->delete();
            $request->session()->flash('success', 'Sector deleted successfully');
            return redirect()->route('admin.show_sectors', $award_program);
        }

        $request->session()->flash('danger', 'Could not find the data requested');
        return redirect()->route('admin.show_sectors', $award_program);
    }
}

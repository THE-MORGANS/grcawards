<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Award;
use App\Models\AwardActivationHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Vinkla\Hashids\Facades\Hashids;
use App\Models\AwardProgram;
use App\Models\Category;
use App\Models\Nominee;
use App\Models\Sector;
use App\Models\Vote;
use App\Models\Voter;

class AwardProgramsController extends Controller
{
    //Admin Actions
    public function getAllAwardPrograms()
    {
        $awps = AwardProgram::all();
        foreach ($awps as $awp) {
            $awp->hashid = Hashids::connection('awardProgram')->encode($awp->id);
            $awp->admin;
        }
        return view('contents.admin.index')->with(['awps' => $awps]);
    }

    public function  getAwardProgramDashboard($award_program)
    {
        $awp_id = Hashids::connection('awardProgram')->decode($award_program);
        $program = AwardProgram::whereKey($awp_id)->firstOrFail();
        $data['currentYear'] = $program;
        $data['stats'] = [
            ['Voters', 'account-group-outline', Voter::count()],
            ['Public votes', 'thumb-up-outline', Vote::where('award_program_id', $program->id)->count()],
            ['Categories', 'shape-outline', Category::where('award_program_id', $program->id)->count()],
            ['Sectors', 'layers-outline', Sector::where('award_program_id', $program->id)->count()],
            ['Awards', 'trophy-outline', Award::where('award_program_id', $program->id)->count()],
            ['Nominees', 'account-outline', Nominee::where('award_program_id', $program->id)->count()],
        ];
        $data['voters_pg'] = Voter::latest()->simplePaginate(10);
        return view('contents.admin.dashboard', $data);
    }

    public function addAwardProgram(Request $request)
    {
        $request->validate([
            'award_name' => ['required', 'string'],
            'award_year' => ['required', 'integer', 'between:2020,2100'],
            'award_location' => ['required', 'string'],
        ]);

        $awp = new AwardProgram;
        $awp->name = $request->award_name;
        $awp->year = $request->award_year;
        $awp->location = $request->award_location;
        $awp->admin_id = Auth::guard('admin')->id();
        $awp->status = 0;
        $awp->save();

        return redirect()->route('award.programs');
    }

    public function updateAwardProgram(Request $request, $award_program)
    {
        $request->validate([
            'award_name' => ['required', 'string'],
            'award_year' => ['required', 'integer', 'between:2020,2100'],
            'award_location' => ['required', 'string'],
        ]);

        $awp_id = Hashids::connection('awardProgram')->decode($award_program);
        if ($awp = AwardProgram::where('id', $awp_id)->first()) 
        {
            $awp->name = $request->award_name;
            $awp->year = $request->award_year;
            $awp->location = $request->award_location;
            $awp->admin_id = Auth::guard('admin')->id();
            $awp->save();

            $request->session()->flash('success', 'Award Program Updated Successfully');
            return redirect()->route('award.programs');
        }
        $request->session()->flash('danger', 'Could not find award program on our Database');
        return redirect()->route('award.programs');
    }

    public function deleteAwardProgram(Request $request, $award_program)
    {
        $awp_id = Hashids::connection('awardProgram')->decode($award_program);

        if ($awp = AwardProgram::where('id', $awp_id)->first()) {
            if (Category::where('award_program_id', $awp->id)->exists()) {
                return redirect()->route('award.programs')->with('danger', "{$awp->name} has categories and awards, so it cannot be deleted. Deactivate it instead.");
            }
            $awp->delete();
            $request->session()->flash('success', 'Award Program Deleted Successfully');
            return redirect()->route('award.programs');
        }

        $request->session()->flash('danger', 'Could not find award program on our Database');
        return redirect()->route('award.programs');
    }

    public function activateAwardProgram(Request $request, $award_program)
    {
        return $this->setProgramStatus($request, $award_program, true);
    }

    public function deactivateAwardProgram(Request $request, $award_program)
    {
        return $this->setProgramStatus($request, $award_program, false);
    }

    public function activationHistory(Request $request, $award_program)
    {
        $program = AwardProgram::whereKey(Hashids::connection('awardProgram')->decode($award_program))->firstOrFail();
        $history = AwardActivationHistory::where('award_program_id', $program->id)->latest('id')->get();

        return view('contents.admin.activation_history', [
            'award_program' => $award_program,
            'program' => $program,
            'history' => $history,
            // Accounts live in the shared database, whichever region is selected.
            'admins' => Admin::on('mysql')->whereIn('id', $history->pluck('admin_id'))->get()->keyBy('id'),
            'region' => $request->attributes->get('resolved_region'),
        ]);
    }

    /**
     * The history row goes first: award_programs is MyISAM in Africa and
     * Europe, so a status change there couldn't be rolled back if logging failed.
     */
    private function setProgramStatus(Request $request, $award_program, bool $active)
    {
        $request->validate(['reason' => ['required', 'string', 'max:1000']]);

        $awp = AwardProgram::whereKey(Hashids::connection('awardProgram')->decode($award_program))->firstOrFail();
        $action = $active ? 'activated' : 'deactivated';

        if ((bool) $awp->status === $active) {
            return redirect()->route('award.programs')->with('danger', "{$awp->name} is already {$action}.");
        }

        AwardActivationHistory::create([
            'award_program_id' => $awp->id,
            'action' => $action,
            'admin_id' => Auth::guard('admin')->id(),
            'reason' => $request->reason,
        ]);

        $awp->status = (int) $active;
        $awp->save();

        return redirect()->route('award.programs')->with('success', "{$awp->name} has been {$action}.");
    }
}

<?php

namespace App\Http\Controllers;

use App\Mail\VotingLink;
use App\Models\Award;
use App\Models\AwardProgram;
use App\Models\Nominee;
use App\Models\Vote;
use App\Models\VoteCount;
use App\Models\Voter;
use App\Services\CycleWindows;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Vinkla\Hashids\Facades\Hashids;

/**
 * Public voting from 2027. Voters prove their email address with an emailed
 * link, then vote once per award. Who is voting is kept in the session per
 * region, because voter ids repeat across the regional databases.
 */
class VoteController extends Controller
{
    public function index()
    {
        return view('contents.voter.vote.index', [
            'regions' => array_map(fn ($region) => $region + ['program' => CycleWindows::regionProgram($region)], config('regions', [])),
        ]);
    }

    public function show(Request $request, string $region)
    {
        $program = CycleWindows::program();
        $voter = $program && $program->isOpen('voting') ? $this->voter($request, $program) : null;

        return view('contents.voter.vote.region', [
            'region' => $request->attributes->get('resolved_region'),
            'program' => $program,
            'voter' => $voter,
            'categories' => $voter ? $this->ballot($program) : collect(),
            'votes' => $voter ? Vote::where('voter', $voter->id)->pluck('nominee_id', 'award_id') : collect(),
        ]);
    }

    public function start(Request $request, string $region)
    {
        $request->validate([
            'email' => ['required', 'string', 'email', 'max:191'],
            'captcha' => ['required', 'captcha'],
            'agree' => ['accepted'],
        ], [
            'captcha.captcha' => 'The code does not match the image. Please try again.',
            'agree.accepted' => 'Please accept the privacy policy and terms.',
        ], ['captcha' => 'code']);

        $program = CycleWindows::program();
        $email = mb_strtolower(trim($request->email));

        // One voter per email, even if the form is sent twice at once.
        $voter = $this->locked("voter:{$email}", fn () => Voter::where('award_program_id', $program->id)->where('email', $email)->first()
            ?? Voter::create([
                'email' => $email,
                'token' => Str::random(40),
                'ip_address' => $request->ip(),
                'agreement' => 1,
                'award_program_id' => $program->id,
            ]));

        // Signed without the domain, so it still validates behind a proxy.
        $path = URL::temporarySignedRoute('vote.confirm', now()->addDay(), [$region, Hashids::connection('voter')->encode($voter->id)], false);

        try {
            Mail::to($email)->send(new VotingLink($request->attributes->get('resolved_region')['label'], url($path)));
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->withErrors(['email' => 'We could not send the email just now. Please try again later.']);
        }

        return redirect()->route('vote.region', $region)->with('link_sent', true);
    }

    public function confirm(Request $request, string $region, string $voter)
    {
        $program = CycleWindows::program();
        $voter = $request->hasValidSignature(false)
            ? Voter::where('award_program_id', $program->id)->find(Hashids::connection('voter')->decode($voter)[0] ?? null)
            : null;

        if (!$voter) {
            return redirect()->route('vote.region', $region)->with('vote_error', 'That voting link has expired or is not valid. Please request a new one.');
        }

        if (!$voter->email_verified) {
            $voter->forceFill(['email_verified' => true, 'email_verified_at' => now()])->save();
        }

        $request->session()->regenerate();
        $request->session()->put("voter.{$region}", $voter->id);

        return redirect()->route('vote.region', $region);
    }

    public function store(Request $request, string $region, string $award)
    {
        $program = CycleWindows::program();
        $voter = $this->voter($request, $program);

        if (!$voter) {
            return redirect()->route('vote.region', $region)->with('vote_error', 'Please enter your email address to vote.');
        }

        $award = Award::where('award_program_id', $program->id)->where('is_judges_only', false)
            ->findOrFail(Hashids::connection('award')->decode($award)[0] ?? null);
        $nomineeId = Hashids::connection('nominee')->decode((string) $request->input('nominee'))[0] ?? null;
        $back = redirect()->to(route('vote.region', $region) . '#award-' . $award->id);

        if (!Nominee::forAward($award)->contains('id', $nomineeId)) {
            return $back->with('vote_error', 'Please choose a nominee.');
        }

        // Locked because votes is MyISAM in Africa and Europe: without it, two
        // requests at once could both pass the check and count twice.
        $saved = $this->locked("award:{$award->id}", function () use ($request, $program, $voter, $award, $nomineeId) {
            if (Vote::where(['voter' => $voter->id, 'award_id' => $award->id])->exists()) {
                return false;
            }

            Vote::create([
                'ip_address' => $request->ip(),
                'voter' => $voter->id,
                'award_id' => $award->id,
                'nominee_id' => $nomineeId,
                'award_program_id' => $program->id,
            ]);

            VoteCount::updateOrCreate(
                ['nominee_id' => $nomineeId, 'award_id' => $award->id],
                [
                    'award_program_id' => $program->id,
                    'voteCount' => Vote::where(['nominee_id' => $nomineeId, 'award_id' => $award->id])->count(),
                ]
            );

            return true;
        });

        return $saved
            ? $back->with('vote_success', "Your vote for {$award->name} has been counted.")
            : $back->with('vote_error', 'You have already voted for this award.');
    }

    private function voter(Request $request, AwardProgram $program): ?Voter
    {
        $id = $request->session()->get('voter.' . $request->route('region'));

        return $id ? Voter::where('award_program_id', $program->id)->find($id) : null;
    }

    /**
     * The awards open to public voting, grouped by category. Awards without
     * nominees, and those decided by judges alone, are left out.
     */
    private function ballot(AwardProgram $program)
    {
        $awards = Award::with('sector.category')
            ->where('award_program_id', $program->id)
            ->where('is_judges_only', false)
            ->orderBy('code')
            ->get();

        foreach ($awards as $award) {
            $award->hashid = Hashids::connection('award')->encode($award->id);
            $award->ballot = Nominee::forAward($award)->each(function ($nominee) {
                $nominee->hashid = Hashids::connection('nominee')->encode($nominee->id);
            });
        }

        return $awards->filter(fn ($award) => $award->ballot->isNotEmpty())
            ->groupBy(fn ($award) => $award->sector->category->name);
    }

    private function locked(string $name, callable $callback)
    {
        $name = md5(config('database.default') . $name);
        abort_unless(DB::selectOne('select get_lock(?, 10) as ok', [$name])->ok, 503);

        try {
            return $callback();
        } finally {
            DB::selectOne('select release_lock(?)', [$name]);
        }
    }
}

<?php 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Judges\
{JudgesController, NomineeVotesResultController, NominessDetailsController, NominessVotesController, AddJudgesController,
    LoadJudgesController, StoreNominessVotesController, UpdateAdminController, CreateNominessController, TopNomineesController,
    JudgeFeedbackSurveyController, JudgeResultsController
};

Route::prefix('judges')->group(function(){
    Route::get('', [JudgesController::class, 'getJudges'])->name('admin.get_judges');
    Route::post('create', [AddJudgesController::class, 'addJudges'])->name('admin.create_judges');
    Route::post('update', [UpdateAdminController::class, 'UpdateJudges'])->name('admin.update_judges');
    Route::get('judgingcategory', [LoadJudgesController::class, 'loadJudgingCategoryPage'])->name('admin.load_judging_category_page');
    Route::middleware('judge_voting_closed')->get('judgescategory', [JudgesController::class, 'ViewJudgeCategoryPage'])->name('admin.load_judge_category_page');
    Route::get('judgescategoryresults', [LoadJudgesController::class, 'ViewJudgeCategoryPageResults'])->name('admin.load_judge_category_page_results');
    Route::get('judgingsector/{category_id}', [LoadJudgesController::class, 'loadJudgingCategorySectorPage'])->name('admin.load_judging_category_sector_page');
    Route::middleware('judge_voting_closed')->get('judgesector/{category_id}', [LoadJudgesController::class, 'loadJudgeCategorySectorPage'])->name('admin.load_judge_category_sector_page');
    Route::get('judgesectorresults/{category_id}', [LoadJudgesController::class, 'loadJudgeCategorySectorPageResults'])->name('admin.load_judge_category_sector_page_results');
    Route::get('judging/{category_id}/{sector_id}', [LoadJudgesController::class, 'loadJudgingAwards'])->name('admin.load_judging_awards');
    Route::middleware('judge_voting_closed')->get('judge/{category_id}/{sector_id}', [LoadJudgesController::class, 'loadJudgeAwards'])->name('admin.load_judge_awards');
    Route::get('judgeresults/{category_id}/{sector_id}', [LoadJudgesController::class, 'loadJudgeAwardsResults'])->name('admin.load_judge_awards_results');
    Route::middleware('judge_voting_closed')->get('criteria/{category_id}', [CreateNominessController::class, 'CreateNominessVotes'])->name('admin.create_nominess_awards');
    Route::get('index/{id}', [JudgesController::class, 'Index'])->name('judgeVotes.index');
    Route::post('nominess/details', [NominessDetailsController::class, 'getNominessDetails'])->name('admin.getNominessDetails');
    Route::middleware('judge_voting_closed')->get('nominees/{category_id}', [NominessVotesController::class, 'ViewNominessVotes'])->name('admin.view_nominess_awards');
    Route::get('nomineesresults/{award_id}', [NomineeVotesResultController::class, 'ViewNominessVotesResults'])->name('admin.view_nominess_awards_results');
    Route::middleware('judge_voting_closed')->post('nominess/store', [StoreNominessVotesController::class, 'StoreNominessVotes'])->name('admin.StoreNominessVotes');

    Route::middleware(['judge', 'judge_voting_closed'])->get('top-nominees', [TopNomineesController::class, 'ViewTopNominees'])->name('admin.top_nominees')->withoutMiddleware('super_admin');
    Route::middleware(['judge', 'judge_voting_closed'])->post('top-nominees/vote', [TopNomineesController::class, 'SubmitVote'])->name('admin.top_nominees.vote')->withoutMiddleware('super_admin');

    Route::middleware('judge')->get('feedback-survey', [JudgeFeedbackSurveyController::class, 'show'])->name('admin.judge_feedback_survey')->withoutMiddleware('super_admin');
    Route::middleware('judge')->post('feedback-survey', [JudgeFeedbackSurveyController::class, 'submit'])->name('admin.judge_feedback_survey.submit')->withoutMiddleware('super_admin');

    Route::get('votes-results', [JudgeResultsController::class, 'categories'])->name('admin.judges_votes_results');
    Route::get('votes-results/award/{award_id}', [JudgeResultsController::class, 'awardResults'])->name('admin.judges_votes_results.award');
    Route::get('votes-results/{category_id}', [JudgeResultsController::class, 'sectorsAwards'])->name('admin.judges_votes_results.sectors');
});
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AwardController;
use App\Http\Controllers\VoterController;
use App\Http\Controllers\SectorController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\VoteCountController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\AwardProgramsController;
use App\Http\Controllers\AwardProgramDatesController;
use App\Http\Controllers\AdminRegionController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\VoterLoginController;
use App\Http\Controllers\Auth\VoterRegisterController;
use App\Http\Controllers\JudgeController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\LusakaSummitController;
use App\Http\Controllers\LusakaSponsorshipController;
use App\Http\Controllers\Auth\LusakaAdminController;
use App\Http\Controllers\LusakaRegistrationController;
use App\Http\Controllers\AwardsSummitPaymentController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\JudgeFeedbackSurveyAdminController;
use App\Http\Controllers\AwardWinnerController;
use App\Http\Controllers\VoteSummaryController;
use App\Http\Controllers\GuestRegistrationController;
use App\Http\Controllers\NominationController;
use App\Http\Controllers\SiteContentController;
use App\Http\Controllers\NominationConsentController;
use App\Http\Controllers\NominationModerationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('contents.admin.dashboard');
// });

//Admin Route




Route::prefix('admin')->group(function () {
    Route::get('login', [AdminLoginController::class, 'showAdminLoginForm'])->name('admin.login');
    Route::post('login', [AdminLoginController::class, 'login'])->name('admin.loginn');
    Route::middleware(['auth:admin', 'super_admin'])->get('/images/upload', [AdminController::class, 'UploadFile'])->name('admin.UploadFile');
    Route::middleware(['auth:admin', 'super_admin'])->post('/images/uploads', [AdminController::class, 'UploadFiles'])->name('admin.UploadFiles');
    Route::middleware(['auth:admin', 'admin_region'])->get('', [AwardProgramsController::class, 'getAllAwardPrograms'])->name('award.programs');
    Route::middleware('auth:admin')->get('region/{region}', [AdminRegionController::class, 'switch'])->name('admin.region.switch');
    // Super admins only by default: judges share the auth:admin guard, so pages
    // they need must opt out with withoutMiddleware('super_admin').
    Route::middleware(['auth:admin', 'super_admin', 'admin_region'])->prefix('award-programs')->group(function () {
        Route::post('create', [AwardProgramsController::class, 'AddAwardProgram'])->name('award.program.create');
        Route::prefix('{award_program}')->group(function () {
            Route::get('dashboard', [AwardProgramsController::class, 'getAwardProgramDashboard'])->name('award.program')->withoutMiddleware('super_admin');
            Route::get('edit', [AwardProgramsController::class, 'editAwardProgram'])->name('award.program.edit');
            Route::get('delete', [AwardProgramsController::class, 'deleteAwardProgram'])->name('award.program.delete');
            Route::put('update', [AwardProgramsController::class, 'updateAwardProgram'])->name('award.program.update');
            Route::get('dates', [AwardProgramDatesController::class, 'edit'])->name('award.program.dates');
            Route::put('dates', [AwardProgramDatesController::class, 'update'])->name('award.program.dates.update');
            Route::get('history', [AwardProgramsController::class, 'activationHistory'])->name('award.program.history');
            Route::post('activate', [AwardProgramsController::class, 'activateAwardProgram'])->name('award.program.activate');
            Route::post('deactivate', [AwardProgramsController::class, 'deactivateAwardProgram'])->name('award.program.deactivate');

            Route::prefix('categories')->group(function () {
                Route::get('', [CategoryController::class, 'getCategories'])->name('admin.show_categories');
                Route::post('create', [CategoryController::class, 'addCategory'])->name('admin.create_category');
                Route::put('{category}/update', [CategoryController::class, 'updateCategory'])->name('admin.update_category');
                Route::delete('{category}/delete', [CategoryController::class, 'deleteCategory'])->name('admin.delete_category');
                Route::get('{category}/sectors', [CategoryController::class, 'getSpecificSectors'])->name('admin.get_sectors');
            });

            Route::prefix('sectors')->group(function () {
                Route::get('', [SectorController::class, 'getSectors'])->name('admin.show_sectors');
                Route::post('create', [SectorController::class, 'addSector'])->name('admin.create_sector');
                Route::put('{sector}/update', [SectorController::class, 'updateSector'])->name('admin.update_sector');
                Route::delete('{sector}/delete', [SectorController::class, 'deleteSector'])->name('admin.delete_sector');
            });

            Route::prefix('awards')->group(function () {
                Route::get('', [AwardController::class, 'getAwards'])->name('admin.show_awards');
                Route::post('create', [AwardController::class, 'addAward'])->name('admin.create_award');
                Route::put('{award}/update', [AwardController::class, 'updateAward'])->name('admin.update_award');
                Route::delete('{award}/delete', [AwardController::class, 'deleteAward'])->name('admin.delete_award');
            });

            Route::prefix('votes')->group(function () {
                Route::get('', [VoteCountController::class, 'getCatSec'])->name('admin.get_cat_sec');
                Route::get('categories/{category}', [VoteCountController::class, 'getSectorsAwards'])->name('admin.get_sectors_awards');
                Route::get('categories/{category}/export', [VoteCountController::class, 'exportSectorsAwards'])->name('admin.export_sectors_awards');
            });

            Route::prefix('voters')->group(function () {
                Route::get('', [VoterController::class, 'getVoters'])->name('admin.get_voters');
            });

            Route::prefix('admins')->group(function () {
                Route::get('', [AdminController::class, 'getAdmins'])->name('admin.get_admins');
            });


            Route::prefix('summit')->group(function () {
                Route::get('/', [JudgeController::class, 'ShowRegisteredUsers'])->name('admin.ShowRegisteredUsers');
            });
            Route::prefix('emails')->group(function () {
                Route::get('/', [ReminderController::class, 'emailPage'])->name('admin.emailPage');
                Route::post('/send', [ReminderController::class, 'sendEmail'])->name('admin.sendUserEmail');
            });

            Route::prefix('audit-logs')->group(function () {
                Route::get('', [AuditLogController::class, 'index'])->name('admin.audit_logs');
            });

            Route::prefix('judge-feedback')->group(function () {
                Route::get('', [JudgeFeedbackSurveyAdminController::class, 'index'])->name('admin.judge_feedback.index');
                Route::get('{submission}', [JudgeFeedbackSurveyAdminController::class, 'show'])->name('admin.judge_feedback.show');
            });

            Route::prefix('summary')->group(function () {
                Route::get('', [VoteSummaryController::class, 'index'])->name('admin.vote_summary');
                Route::get('export', [VoteSummaryController::class, 'export'])->name('admin.vote_summary.export');
                Route::get('pdf', [VoteSummaryController::class, 'pdf'])->name('admin.vote_summary.pdf');
            });

            Route::prefix('winners')->group(function () {
                Route::get('', [AwardWinnerController::class, 'categories'])->name('admin.winners');
                Route::get('award/{award_id}', [AwardWinnerController::class, 'winners'])->name('admin.winners.show');
                Route::post('award/{award_id}/demote', [AwardWinnerController::class, 'demote'])->name('admin.winners.demote');
                Route::delete('award/{award_id}/demote/{demotion}', [AwardWinnerController::class, 'undoDemote'])->name('admin.winners.demote.undo');
                Route::get('{category_id}', [AwardWinnerController::class, 'sectorsAwards'])->name('admin.winners.sectors');
            });

            Route::prefix('ticket-sales')->group(function () {
                Route::get('', [AwardsSummitPaymentController::class, 'adminIndex'])->name('admin.ticket_sales');
                Route::get('export', [AwardsSummitPaymentController::class, 'adminExport'])->name('admin.ticket_sales.export');
                Route::delete('{registration}', [AwardsSummitPaymentController::class, 'adminDestroy'])->name('admin.ticket_sales.destroy');
                Route::post('{registration}/resend-confirmation', [AwardsSummitPaymentController::class, 'adminResendConfirmation'])->name('admin.ticket_sales.resend');
            });

            Route::middleware('super_admin')->prefix('nominations')->group(function () {
                Route::get('', [NominationModerationController::class, 'index'])->name('admin.nominations.index');
                Route::get('documents/{document}', [NominationModerationController::class, 'document'])->whereNumber('document')->name('admin.nominations.document');
                Route::get('{submission}', [NominationModerationController::class, 'show'])->whereNumber('submission')->name('admin.nominations.show');
                Route::post('{submission}/{action}', [NominationModerationController::class, 'update'])->whereNumber('submission')->where('action', 'review|approve|reject|reopen|resend')->name('admin.nominations.update');
            });

            require __DIR__ . '/judges.php';
        });
    });

    Route::get('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    // Route::get('add', [AdminAuthController::class, 'showAddAdminForm']);
    // Route::post('store', [AdminAuthController::class, 'adminRegister']);
    // Route::delete('delete', [AdminAuthController::class, 'adminDelete']);
    // Route::put('', [AdminAuthController::class, 'adminUpdate']);
    // Route::get('', [AdminAuthController::class, 'setPassword']);

});

// Lusaka Summit Admin Routes
Route::prefix('lusaka/admin')->group(function () {
    Route::get('', [LusakaAdminController::class, 'showLoginForm'])->name('lusaka.admin.login');
    Route::post('login', [LusakaAdminController::class, 'login'])->name('lusaka.admin.login.post');

    Route::middleware('lusaka_admin_auth')->group(function () {
        Route::get('dashboard', [LusakaRegistrationController::class, 'dashboard'])->name('lusaka.admin.dashboard');
        Route::get('attendance', [LusakaRegistrationController::class, 'attendance'])->name('lusaka.admin.attendance');
        Route::get('attendance/export', [LusakaRegistrationController::class, 'exportAttendance'])->name('lusaka.admin.attendance.export');
        Route::post('attendance/toggle', [LusakaRegistrationController::class, 'toggleAttendance'])->name('lusaka.admin.attendance.toggle');
        Route::get('export', [LusakaRegistrationController::class, 'exportToExcel'])->name('lusaka.admin.export');
        Route::get('logout', [LusakaAdminController::class, 'logout'])->name('lusaka.admin.logout');
    });
});

// Route::get('/', [LandingController::class, 'showLandingPageIndex'])->name('show_landing_index');

// require __DIR__.'/Ukroutes.php';

Route::get('register', [VoterRegisterController::class, 'showRegisterForm'])->name('show_register_form');
Route::post('register', [VoterRegisterController::class, 'register'])->name('register')->middleware('voting_closed');
Route::get('register/success', [VoterRegisterController::class, 'showPostRegisterForm'])->name('register_success');
Route::get('voters/{voter}/verify', [VoterLoginController::class, 'voterVerify'])->name('verify_voter');
Route::get('login', [VoterLoginController::class, 'showLoginForm'])->name('show_login_form');
Route::post('login', [VoterLoginController::class, 'login'])->name('login')->middleware('voting_closed');
Route::get('/', [LandingPageController::class, 'showLandingIndex'])->name('landing.index');
Route::get('event', [LandingPageController::class, 'showEditionAfrica'])->name('edition.africa');
Route::get('event/speakers-nairobi-2026', [LandingPageController::class, 'showEventSpeakers'])->name('edition.africa.speakers');
Route::get('tickets', [LandingPageController::class, 'showTickets'])->name('show_tickets');
Route::get('about/history', [SiteContentController::class, 'history'])->name('about.history');
Route::get('about/founder', [SiteContentController::class, 'founder'])->name('about.founder');
Route::get('regional-editions', [SiteContentController::class, 'regions'])->name('regions.index');
Route::get('regional-editions/{region}', [SiteContentController::class, 'region'])->name('regions.show');
Route::get('the-award/categories', [SiteContentController::class, 'categories'])->name('award.categories');
Route::get('the-award/nomination-guidelines', [SiteContentController::class, 'guidelines'])->name('award.guidelines');
Route::get('summit/exhibition', [SiteContentController::class, 'exhibition'])->name('summit.exhibition');
Route::redirect('hall-of-fame', '/the-award/all-winners', 301);
Route::get('past-winners', [LandingPageController::class, 'showPastWinners'])->name('show_past_winners');
Route::get('the-award/about-the-award', [LandingPageController::class, 'showAboutTheAward'])->name('about_the_award');
Route::get('the-award/uk-awards', [LandingPageController::class, 'showAboutUKAwards'])->name('about_uk_awards');
Route::get('the-award/sectors-and-categories', [LandingPageController::class, 'showSectorsAndCategories'])->name('show_sect_cat');
Route::get('the-award/top-nominees', [LandingPageController::class, 'showTopNominees'])->name('show_top_nominees');
Route::get('the-award/all-winners', [LandingPageController::class, 'showAllWinners'])->name('show_all_winners');
Route::get('the-award/the-organizers', [LandingPageController::class, 'showTheOrganizers'])->name('show_organizers');
Route::get('the-award/contact-us', [LandingPageController::class, 'showContactUs'])->name('show_contact');
Route::get('judges/meet-our-judges', [LandingPageController::class, 'showJudges'])->name('meet_judges');
Route::get('advisory/governing-council', [LandingPageController::class, 'BoardMembers'])->name('board_members');
Route::get('judges/judging-process', [LandingPageController::class, 'showJudgingProcess'])->name('judging_process');
Route::get('sponsors', [LandingPageController::class, 'showSponsors'])->name('show_sponsors');
Route::get('others/faqs', [LandingPageController::class, 'showFaqs'])->name('show_faqs');
Route::get('vision-mission-statement', [LandingPageController::class, 'VisionMission'])->name('visionMission');
Route::get('others/privacy-policy', [LandingPageController::class, 'showPolicy'])->name('show_policy');
Route::get('others/terms-and-conditions', [LandingPageController::class, 'showTc'])->name('show_tc');
Route::get('media/press-announcements', [LandingPageController::class, 'showPress'])->name('show_press');
Route::get('2021/shortlisted-nominees', [LandingPageController::class, 'showShortlistedNominees'])->name('show_shortlisted_nomineees');
Route::get('winners/2021', [LandingPageController::class, 'showWinners'])->name('show_winners');
Route::get('winners/2022', [LandingPageController::class, 'showWinners2022'])->name('show_winners2022');
Route::get('winners/2023', [LandingPageController::class, 'showWinners2023'])->name('show_winners2023');
Route::get('winners/2024', [LandingPageController::class, 'showWinners2024'])->name('show_winners2024');
Route::get('winners/2025', [LandingPageController::class, 'showWinners2025'])->name('show_winners2025');

Route::get('media/pictures', [LandingPageController::class, 'showPicturesCategories'])->name('show_pictures_categories');
Route::get('media/pictures/{award_program}', [LandingPageController::class, 'showPictures'])->name('show_pictures');

Route::get('summit/wigrc-2026', [LandingPageController::class, 'showSummitWGRC2026'])->name('show_summit_wgrc_2026');
Route::get('summit/grc-summit-2026', [LandingPageController::class, 'showSummitLusaka2026'])->name('show_summit_2026');

Route::get('summit/lusaka-2026/register', [LandingPageController::class, 'showSummitLusaka2026Register'])->name('landing.summit_lusaka_2026_register');
Route::get('summit/lusaka-2026/payment', [LandingPageController::class, 'showSummitLusaka2026Payment'])->name('landing.summit_lusaka_2026_payment');
Route::post('summit/lusaka-2026/payment/initiate', [LusakaSummitController::class, 'initiatePayment'])->name('summit.payment.initiate');
Route::get('summit/lusaka-2026/payment/success', [LusakaSummitController::class, 'paymentSuccess'])->name('summit.payment.success');
Route::get('summit/lusaka-2026/payment/cancel', [LusakaSummitController::class, 'paymentCancel'])->name('summit.payment.cancel');
Route::get('summit/lusaka-2026/slots', [LusakaSummitController::class, 'getRemainingSlots'])->name('summit.slots');
Route::post('summit/lusaka-2026/sponsorship/download', [LusakaSponsorshipController::class, 'downloadProspectus'])->name('summit.sponsorship.download');

Route::get('awards-summit/payment/success', [AwardsSummitPaymentController::class, 'paymentSuccess'])->name('awards_summit.payment.success');
Route::get('awards-summit/payment/cancel', [AwardsSummitPaymentController::class, 'paymentCancel'])->name('awards_summit.payment.cancel');
Route::post('awards-summit/payment/initiate', [AwardsSummitPaymentController::class, 'initiatePayment'])->name('awards_summit.payment.initiate');
Route::get('awards-summit/reserve/{ticket}', [AwardsSummitPaymentController::class, 'showPayment'])->name('awards_summit.payment');
Route::get('awards-summit/slots', [AwardsSummitPaymentController::class, 'getRemainingSlots'])->name('awards_summit.slots');

Route::get('awards-summit/guest-registration', [GuestRegistrationController::class, 'showForm'])->name('awards_summit.guest.show');
Route::post('awards-summit/guest-registration', [GuestRegistrationController::class, 'register'])->name('awards_summit.guest.register');

Route::post('awards-summit/payment/paypal/initiate', [AwardsSummitPaymentController::class, 'initiatePaypalPayment'])->name('awards_summit.payment.paypal.initiate');
Route::get('awards-summit/payment/paypal/success', [AwardsSummitPaymentController::class, 'paypalPaymentSuccess'])->name('awards_summit.payment.paypal.success');
Route::get('awards-summit/payment/paypal/cancel', [AwardsSummitPaymentController::class, 'paypalPaymentCancel'])->name('awards_summit.payment.paypal.cancel');

Route::get('summit/mid-year-2026', [LandingPageController::class, 'showSummitMidYear2026'])->name('show_summit_mid_year_2026');

Route::get('summit/', [LandingPageController::class, 'showSummit'])->name('show_summit');
Route::get('summit/2024', [LandingPageController::class, 'showSummit2024'])->name('show_summit_2024');
Route::get('summit/2023', [LandingPageController::class, 'showSummit2023'])->name('show_summit_2023');
Route::get('summit/2022', [LandingPageController::class, 'showSummit2022'])->name('show_summit_2022');
Route::get('programme', [LandingPageController::class, 'Programme'])->name('summit_programme');
Route::get('summit/register', [LandingPageController::class, 'SummitRegister'])->name('summit_register');
Route::post('summit/register/submit', [LandingPageController::class, 'SubmitRegisterForm'])->name('grcformRegister');
Route::get('code-of-conduct', [LandingPageController::class, 'CodeOfConduct'])->name('CodeOfConduct');
// Route::get('{award}/vote/{nominee}', [VoteController::class, 'addVote'])->name('add.vote');
Route::get('logout', [VoterLoginController::class, 'logout'])->name('logout');

Route::prefix('vote')->name('vote.')->group(function () {
    Route::get('', [VoteController::class, 'index'])->name('index');

    Route::middleware('nomination_region')->prefix('{region}')->group(function () {
        Route::get('', [VoteController::class, 'show'])->name('region');

        Route::middleware('cycle_open:voting')->group(function () {
            Route::post('start', [VoteController::class, 'start'])->middleware('throttle:20,60')->name('start');
            Route::get('confirm/{voter}', [VoteController::class, 'confirm'])->name('confirm');
            Route::post('award/{award}', [VoteController::class, 'store'])->middleware('throttle:120,10')->name('store');
        });
    });
});

Route::prefix('nominate')->name('nominate.')->group(function () {
    Route::get('', [NominationController::class, 'chooseRegion'])->name('region');

    Route::middleware('nomination_region')->prefix('{region}')->group(function () {
        Route::get('', [NominationController::class, 'chooseCategory'])->name('category');
        Route::get('category/{category}', [NominationController::class, 'chooseAward'])->name('award');
        Route::get('category/{category}/award/{award}', [NominationController::class, 'startSubmission'])->name('submission');
        Route::post('category/{category}/award/{award}', [NominationController::class, 'storeSubmission'])->middleware(['cycle_open:nominations', 'throttle:20,60'])->name('store');
        Route::get('consent/{token}', [NominationConsentController::class, 'show'])->middleware('throttle:30,1')->name('consent');
        Route::post('consent/{token}', [NominationConsentController::class, 'respond'])->middleware('throttle:30,1')->name('consent.respond');
    });
});

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNominationSubmissionsTable extends Migration
{
    /**
     * Phase 5 (public nomination wizard). One row per wizard run, staged
     * here until an admin approves it (AddNewNominee's dedupe logic then
     * creates/updates the real Nominee row) — this staging step is the
     * moderation gate the old single-field `add/new/nominee` endpoint never
     * had. No FK constraints, matching this codebase's existing convention
     * for new tables (award_demotions, nominee_evidence) — awards/categories
     * are MyISAM on the oldest two regions, which can't support them anyway.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('nomination_submissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('award_program_id');
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('sector_id');
            $table->unsignedBigInteger('award_id');

            // pending -> under_review -> approved/rejected. Third-party
            // submissions additionally wait in pending_consent (Phase 5d)
            // before they ever reach pending.
            $table->string('status')->default('pending');

            $table->string('nominee_name');
            $table->string('nominee_type'); // individual | team | organisation
            $table->string('nominee_designation')->nullable();
            $table->string('nominee_organisation')->nullable();
            $table->string('nominee_country');

            $table->string('nominator_name');
            $table->string('nominator_email');
            $table->string('nominator_phone')->nullable();
            $table->boolean('is_third_party')->default(false);

            $table->text('profile_text')->nullable(); // up to 150 words
            $table->text('statement_text')->nullable(); // ~500-800 words

            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->index(['award_program_id', 'award_id']);
            $table->index('status');
        });
    }

    /**
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('nomination_submissions');
    }
}

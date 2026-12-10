<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNominationAchievementsTable extends Migration
{
    /**
     * "At least three measurable achievements or indicators" per submission
     * — one row per achievement rather than a packed field, so Phase 5b's
     * validation can simply require count() >= 3 and each row can carry
     * its own ordering.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('nomination_achievements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('nomination_submission_id');
            $table->text('description');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index('nomination_submission_id');
        });
    }

    /**
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('nomination_achievements');
    }
}

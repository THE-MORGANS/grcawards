<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAwardRubricCriteriaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('award_rubric_criteria', function (Blueprint $table) {
            $table->id();
            // No FK to awards.id: on the live Africa/Europe databases, `awards`
            // is pre-existing MyISAM (no FK support at all — InnoDB refuses to
            // reference it), while the 2 newer regions are InnoDB. Plain
            // indexed column everywhere keeps this table's schema identical
            // across all 4 regions, matching how awards.sector_id/
            // award_program_id already reference other tables without a real
            // enforced constraint on this codebase's live databases.
            $table->unsignedBigInteger('award_id')->index();
            $table->string('label');
            $table->unsignedTinyInteger('weight_pct');
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('award_rubric_criteria');
    }
}

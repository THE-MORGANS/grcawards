<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJudgeCriterionScoresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('judge_criterion_scores', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('judge_id');
            $table->unsignedBigInteger('award_id');
            $table->unsignedBigInteger('nominee_id');
            $table->unsignedBigInteger('criterion_id');
            $table->foreign('criterion_id')->references('id')->on('award_rubric_criteria')->onDelete('cascade');
            $table->unsignedTinyInteger('score');
            $table->text('comment')->nullable();
            $table->timestamps();

            $table->unique(['judge_id', 'award_id', 'nominee_id', 'criterion_id'], 'judge_criterion_scores_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('judge_criterion_scores');
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddReviewFieldsToNominationSubmissions extends Migration
{
    public function up()
    {
        Schema::table('nomination_submissions', function (Blueprint $table) {
            // The public nominee this submission produced, once approved.
            $table->unsignedBigInteger('nominee_id')->nullable();
            // Admin accounts live only in the default database, whatever region this row is in.
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_note')->nullable();
        });
    }

    public function down()
    {
        Schema::table('nomination_submissions', function (Blueprint $table) {
            $table->dropColumn(['nominee_id', 'reviewed_by', 'reviewed_at', 'review_note']);
        });
    }
}

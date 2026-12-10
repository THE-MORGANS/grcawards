<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNominationConsentsTable extends Migration
{
    /**
     * One row per submission: the nominator's own accuracy/privacy
     * declarations, plus (Phase 5d) the third-party nominee consent token
     * and when they confirmed it. Kept as its own table rather than columns
     * on nomination_submissions so the "has this submission actually been
     * declared/consented to yet" check is a simple existence/timestamp
     * check, not a pile of nullable flags on the main row.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('nomination_consents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('nomination_submission_id');

            $table->boolean('accuracy_declaration')->default(false);
            $table->boolean('privacy_declaration')->default(false);
            $table->timestamp('declared_at')->nullable();

            // Phase 5d: only populated when is_third_party is true.
            $table->string('third_party_consent_token')->nullable();
            $table->timestamp('third_party_consent_confirmed_at')->nullable();

            $table->timestamps();

            $table->index('nomination_submission_id');
            $table->unique('third_party_consent_token');
        });
    }

    /**
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('nomination_consents');
    }
}

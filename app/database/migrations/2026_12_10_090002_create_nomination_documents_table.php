<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNominationDocumentsTable extends Migration
{
    /**
     * "Up to three relevant supporting documents or references" per
     * submission. `path` is relative to the private
     * disk in config("nominations.documents_disk") - evidence is
     * confidential, so it must not get a public Cloudinary URL.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('nomination_documents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('nomination_submission_id');
            $table->text('path');
            $table->string('original_filename')->nullable();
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
        Schema::dropIfExists('nomination_documents');
    }
}

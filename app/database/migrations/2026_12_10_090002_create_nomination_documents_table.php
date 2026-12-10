<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNominationDocumentsTable extends Migration
{
    /**
     * "Up to three relevant supporting documents or references" per
     * submission. `path` stores the Cloudinary secure URL — the only
     * upload convention this codebase has (AdminController::UploadFiles(),
     * cloudinary()->upload(...)->getSecurePath()), matching the existing
     * Gallery model's path/type shape rather than inventing a new one.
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

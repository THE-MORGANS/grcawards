<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEventEnquiriesTable extends Migration
{
    // Not tied to an awards region, so it lives in the shared database only,
    // whichever region the migrations are being run against.
    public function up()
    {
        if (Schema::connection('mysql')->hasTable('event_enquiries')) {
            return;
        }

        Schema::connection('mysql')->create('event_enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('event');
            $table->string('type');
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->string('organisation');
            $table->string('job_title');
            $table->string('country');
            $table->text('details')->nullable();
            $table->boolean('wants_updates')->default(false);
            $table->timestamps();
            $table->index('type');
        });
    }

    public function down()
    {
        Schema::connection('mysql')->dropIfExists('event_enquiries');
    }
}

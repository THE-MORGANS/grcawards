<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAwardActivationHistoryTable extends Migration
{
    /**
     * admin_id refers to the shared (Africa) admins table, so it can't be a
     * foreign key in the other regions' databases.
     */
    public function up()
    {
        Schema::create('award_activation_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('award_program_id')->index();
            $table->string('action'); // activated | deactivated
            $table->unsignedBigInteger('admin_id')->nullable();
            $table->text('reason');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('award_activation_history');
    }
}

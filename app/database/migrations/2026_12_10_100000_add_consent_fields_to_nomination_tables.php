<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddConsentFieldsToNominationTables extends Migration
{
    public function up()
    {
        Schema::table('nomination_submissions', function (Blueprint $table) {
            $table->string('nominee_email')->nullable()->after('nominee_name');
            $table->text('conduct_disclosure')->nullable()->after('statement_text');
        });

        Schema::table('nomination_consents', function (Blueprint $table) {
            $table->boolean('due_diligence_consent')->default(false)->after('privacy_declaration');
        });
    }

    public function down()
    {
        Schema::table('nomination_submissions', function (Blueprint $table) {
            $table->dropColumn(['nominee_email', 'conduct_disclosure']);
        });

        Schema::table('nomination_consents', function (Blueprint $table) {
            $table->dropColumn('due_diligence_consent');
        });
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddCycleWindowsToAwardProgramsTable extends Migration
{
    /**
     * Placeholders. Nothing opens until an admin ticks dates_confirmed on the
     * program's dates page, so running this on the live site is safe.
     */
    private const PLACEHOLDERS_2027 = [
        'nominations_opens_at' => '2027-02-01 00:00:00',
        'nominations_closes_at' => '2027-03-31 23:59:00',
        'judging_opens_at' => '2027-04-12 00:00:00',
        'judging_closes_at' => '2027-05-16 23:59:00',
        'voting_opens_at' => '2027-05-24 00:00:00',
        'voting_closes_at' => '2027-06-30 23:59:00',
    ];

    public function up()
    {
        Schema::table('award_programs', function (Blueprint $table) {
            // dateTime, not timestamp: stored as UTC whatever the server's timezone.
            foreach (array_keys(self::PLACEHOLDERS_2027) as $column) {
                $table->dateTime($column)->nullable();
            }
            $table->boolean('dates_confirmed')->default(false);
        });

        DB::table('award_programs')->where('name', 'GRCFinCrimeAwards2027')->update(self::PLACEHOLDERS_2027);

        // Two regional databases were created without this column, so scoring there failed.
        if (!Schema::hasColumn('judges_votes', 'nominee_name')) {
            Schema::table('judges_votes', function (Blueprint $table) {
                $table->string('nominee_name')->nullable();
            });
        }
    }

    public function down()
    {
        Schema::table('award_programs', function (Blueprint $table) {
            $table->dropColumn(array_merge(array_keys(self::PLACEHOLDERS_2027), ['dates_confirmed']));
        });
    }
}

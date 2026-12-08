<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class MigrateAllRegions extends Command
{
    /**
     * Runs `migrate` against every region's own database connection in one
     * step, so a new migration (or a brand-new region) can never silently
     * drift out of sync across the 4 separate databases the way running
     * `php artisan migrate` by hand per-connection easily could.
     *
     * @var string
     */
    protected $signature = 'regions:migrate {--seed : Also run db:seed on each region connection} {--fresh : Use migrate:fresh instead of migrate}';

    /**
     * @var string
     */
    protected $description = 'Run database migrations against every configured region connection (see config/regions.php)';

    public function handle()
    {
        $regions = config('regions', []);

        foreach ($regions as $region) {
            $connection = $region['connection'];
            $label = $connection ?? config('database.default') . ' (default)';

            $this->info("==> {$region['label']} ({$label})");

            $migrateArgs = ['--force' => true];
            if ($connection) {
                $migrateArgs['--database'] = $connection;
            }

            $this->call($this->option('fresh') ? 'migrate:fresh' : 'migrate', $migrateArgs);

            if ($this->option('seed')) {
                $seedArgs = ['--force' => true];
                if ($connection) {
                    $seedArgs['--database'] = $connection;
                }
                $this->call('db:seed', $seedArgs);
            }
        }

        $this->newLine();
        $this->info('All regions migrated.');

        return self::SUCCESS;
    }
}

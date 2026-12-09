<?php

namespace App\Console\Commands;

use Database\Seeders\AwardCatalogueSeeder;
use Illuminate\Console\Command;

class SeedAwardCatalogue extends Command
{
    /**
     * Runs AwardCatalogueSeeder against every region's own database
     * connection in one step (mirrors regions:migrate's pattern), so the
     * standardized 2027 catalogue (8 categories, 30 coded awards) stays in
     * sync across all 4 regional databases instead of being seeded by hand
     * per-connection.
     *
     * @var string
     */
    protected $signature = 'regions:seed-catalogue';

    /**
     * @var string
     */
    protected $description = 'Seed the standardized 2027 award catalogue into every configured region connection (see config/regions.php)';

    public function handle()
    {
        $regions = config('regions', []);

        foreach ($regions as $region) {
            $connection = $region['connection'];
            $label = $connection ?? config('database.default') . ' (default)';

            $this->info("==> {$region['label']} ({$label})");

            $seedArgs = ['--class' => AwardCatalogueSeeder::class, '--force' => true];
            if ($connection) {
                $seedArgs['--database'] = $connection;
            }

            $this->call('db:seed', $seedArgs);
        }

        $this->newLine();
        $this->info('2027 award catalogue seeded in all regions.');

        return self::SUCCESS;
    }
}

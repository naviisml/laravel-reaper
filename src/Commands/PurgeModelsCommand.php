<?php

namespace Naviisml\Reaper\Commands;

use Illuminate\Console\Command;
use Naviisml\Reaper\Jobs\PurgeModels;

class PurgeModelsCommand extends Command
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'reaper:purge';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Immediately purge soft-deleted models past their purge period';

    /**
     * The console command signature.
     *
     * @var string
     */
    protected $signature = 'reaper:purge {--sync : Run purge synchronously instead of via queue}';

    /**
     * Execute the action for the specified module.
     */
    public function handle(): int
    {
        if ($this->option('sync')) {
            $this->info('Running Reaper purge synchronously...');

            new PurgeModels()->handle();
        } else {
            $this->info('Dispatching Reaper purge job...');

            dispatch(new PurgeModels());
        }

        $this->info('Reaper purge triggered successfully.');

        return self::SUCCESS;
    }
}

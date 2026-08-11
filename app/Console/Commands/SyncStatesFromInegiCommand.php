<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Src\Contexts\State\Application\Services\SyncStatesFromInegiService;

#[Signature('states:sync-from-inegi')]
#[Description('Sync state records from INEGI data')]
class SyncStatesFromInegiCommand extends Command
{
    public function __construct(protected SyncStatesFromInegiService $service)
    {
        parent::__construct();
    }
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting INEGI state sync...');

        $this->service->execute();

        $this->info('INEGI state sync completed.');
    }
}

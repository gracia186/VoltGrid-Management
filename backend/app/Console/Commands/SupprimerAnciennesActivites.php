<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ActionsAdmin;
use App\Models\ActionsAgent;
class SupprimerAnciennesActivites extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:supprimer-anciennes-activites';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
  
    public function handle()
{
    ActionsAdmin::where('created_at', '<', now()->subDays(30))->delete();

    ActionsAgent::where('created_at', '<', now()->subDays(30))->delete();

    $this->info('Anciennes activités supprimées avec succès.');
}
    
}

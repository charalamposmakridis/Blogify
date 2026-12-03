<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

#[Signature('project:setup')]
#[Description('Sets all artisan commands to start the project')]
class SetupProject extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for storage link');
        // Check if the file storage doesn't exist
        if(!File::exists(public_path('storage'))){
            // If the file doesn't exist, call the command
            $this->call('storage:link');
        }else{
            // If it exists prints skip message
            $this->info('Storage Link already exists. Skip...');
        }

        // Message for cleaning orphan media
        $this->info('Clean orphan media.');
        // Calls the command for cleaning orphan media
        $this->call('app:clean-orphan-media');

        // Message for fetching external media
        $this->info('Fetch External Articles');
        // Calls the command for fetching external articles from API
        $this->call('app:fetch-external-articles');

        // Message for Queue started
        $this->info('Queue stated.');
        // Calls the command for queue:work
        $this->call('queue:work');

        return Command::SUCCESS;
    }
}

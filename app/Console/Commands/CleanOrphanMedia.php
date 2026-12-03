<?php

namespace App\Console\Commands;

use App\Models\Media;
use Carbon\Carbon;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

#[Signature('app:clean-orphan-media')]
#[Description('Cleans up uploaded media files that were never attached to an article (older than 24h)')]
class CleanOrphanMedia extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            // Media that has null article_id (orphans) and they created more than 24hrs ago
            $orphans= Media::whereNull('article_id')
                ->where('created_at', '<', Carbon::now()->subHours(24))
                ->get();

            // Count of orphan media that deleted
            $count=0;

            // We traverse the array orphans
            foreach ($orphans as $media){
                // If the media exists in the disk (public folder)
                if(Storage::disk('public')->exists($media->file_path)){
                    // Delete the file_path from the disk
                    Storage::disk('public')->delete($media->file_path);
                }

                //Delete the media record
                $media->delete();

                //Increase the counter
                $count++;
            }

            // if the count is greater than 0 (media has deleted)
            // Print log message in laravel.log
            if($count > 0){
                Log::info("Job done: Cleared {$count} orphaned media files.");
            } else {
                Log::info("Job done: No orphaned media files found.");
            }

        }catch (\Throwable $e){
            Log::error('Orphan Media Clean up failed',[
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
        }
    }
}

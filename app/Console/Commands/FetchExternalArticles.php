<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

//name of the command
#[Signature('app:fetch-external-articles')]
//description of the command
#[Description('Fetches new articles from an external API in the Explore tab')]
class FetchExternalArticles extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Displays the message for fetch
        $this->info('Fetch Started');

        try{
            // Stores in the $response variable the HTTP client to get the articles for API
            $response = Http::get('https://dev.to/api/articles?per_page=15');

            //If response is successful
            if($response->successful()){
                // Data from the dev.to API have their own names,
                // so we must synchronize the names of their data with our data
                // Use collect to display the data in the blade
                $articles = collect($response->json())->map(function ($item){
                    // Returns data as object
                    return (object) [
                        'id' => $item['id'],
                        'title' => $item['title'],
                        'slug' => $item['slug'],
                        'body' => $item['description'],
                        'thumbnail' => $item['cover_image'],
                        'created_at' => Carbon::parse($item['published_at']),
                        'user' => (object)[
                            'username' => $item['user']['username'] ?? 'external',
                            'display_name' => $item['user']['name'] ?? 'External Author',
                            'avatar' => $item['user']['profile_image'] ?? null,
                        ],
                        'tags' => collect($item['tag_list'] ?? [])->map(function ($tag){
                            return (object)['name' => $tag];
                        }),
                        'is_external' => true,
                        'url' => $item['url']
                    ];
                });

                // Store the fetched data in the cache
                // external_explore_articles is the 'label' in the cache and json_encode($articles) are the data
                Cache::put('external_explore_articles', json_encode($articles));

                // Success message
                $this->info('Articles saved');
            }else{
                //Prints the error in the laravel.log file
                $this->error('Api failed');
                Log::error('Api scheduler error' . $response->status());
            }
        }catch (\Exception $exception){
            $this->error('Connection error');
            Log::error('API Exception in Scheduler: ' . $exception->getMessage());
        }
    }
}

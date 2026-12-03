<?php

namespace App\Jobs;

use App\Models\Article;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;


class ModerateArticleJob implements ShouldQueue
{
    use Queueable;

    // If for some reason request failed, Laravel will try three more times
    public int $tries = 3;

    /**
     * Create a new job instance.
     */

    // When we call job we pass the article object to it, so that it knows which article it needs to check.
    public function __construct(public Article $article)
    {

    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Merges the article's title and body separates with \n
        // Removes HTML tags,entities and unnecessary spaces
        $plainText = trim(strip_tags(html_entity_decode(
            $this->article->title . "\n" . $this->article->body
        )));

        // Array to send in OpenAI model
        $inputs = [];

        // Checks if the text (title + array) is empty, if it's not stores in the $inputs array
        if($plainText !== ''){
            $inputs[] = [
              'type' => 'text',
              'text' => $plainText,
            ];
        }

        // Checks if the article has thumbnail and if the thumbnail is stored into storage/public
        if(!empty($this->article->thumbnail) && Storage::disk('public')->exists($this->article->thumbnail)){
            // Gets the full path of the thumbnail
            $thumbPath = Storage::disk('public')->path($this->article->thumbnail);

            // From full path gets the mime type, if mime type is not found gets the default 'image/jpeg'
            $thumbMime = mime_content_type($thumbPath) ?: 'image/jpeg';

            // file_get_contents: reads the whole file and returns raw binary bytes
            // base64_encodes: gets those bytes and converts them into a string to pass it in the JSON and communicate with OpenAI API
            $thumbBase64 = base64_encode(file_get_contents($thumbPath));

            // Stores the data into the inputs array to pass it in the OpenAI model for processing
            $inputs[] = [
              'type' => 'image_url',
              'image_url' => [
                  'url' => "data:{$thumbMime};base64,{$thumbBase64}",
              ],
            ];

        }

        // Checks if the relation media is already stored in the memory from controller
        // Or Article model has a relation 'media'
        if($this->article->relationLoaded('media') || method_exists($this->article,'media')){

            // Retrieves the media from the certain Article
            foreach ($this->article->media as $mediaItem){
                // Checks if the certain media exists in the storage/public
                if(Storage::disk('public')->exists($mediaItem->file_path)){
                    // Gets the full path of the media
                    $fullPath = Storage::disk('public')->path($mediaItem->file_path);
                    // From the whole path takes the mime type else gets the default 'image/jpeg'
                    $mimeType = mime_content_type($fullPath) ?: 'image/jpeg';

                    // Gets only the images (checks if the mime type from before starts with image/)
                    if(str_starts_with($mimeType,'image/')){
                        // Encodes in base64 type the image
                        $base64 = base64_encode(file_get_contents($fullPath));

                        $inputs[] = [
                          'type' => 'image_url',
                          'image_url' => [
                              'url' => "data:{$mimeType};base64,{$base64}",
                          ]
                        ];
                    }

                }
            }
        }

        try{
            // Sends a request in HTTP client with header Bearer Token
            // Time to response 25 seconds else throws an error
            // Post method, endpoint, model: AI model that detects the inappropriate content
            // input: array with data we processed before
            $response = Http::withToken(config('services.openai.key'))
                ->timeout(25)
                ->post('https://api.openai.com/v1/moderations',[
                   'model' => 'omni-moderation-latest',
                   'input' => $inputs,
                ]);

            // Checks if the response was successful
            if($response->successful()){

                // From array results get the first array (index=0) and get the key 'flagged'
                // Default 0
                $isFlagged = $response->json('results.0.flagged');

                // From array results get the first array (index=0) and get the key 'category_scores'
                // Default an empty array
                $scores = $response->json('results.0.category_scores');

                //It converts the scores into a Laravel Collection and checks whether at least one category has a score greater than the defined threshold.
                $exceedThreshold = collect($scores)->contains(fn($score)=>
                    is_numeric($score) && $score > 0.7
                );

                // If isFlagged or is above threshold
                if($isFlagged || $exceedThreshold){
                    // Checks if there is thumbnail and deletes it
                    if(!empty($this->article->thumbnail)){
                        Storage::disk('public')->delete($this->article->thumbnail);
                    }

                    // Deletes every media from the article
                    foreach ($this->article->media as $mediaItem){
                        Storage::disk('public')->delete($mediaItem->file_path);
                    }

                    // Deletes the relation media
                    $this->article->media()->delete();

                    // Deletes the article
                    $this->article->delete();

                    // Displays error
                    Log::warning("Article #{$this->article->id} and its assets were removed by background moderation.");
                }
            }
        }catch (\Exception $e){
            Log::error("Background moderation failed for Article #{$this->article->id}: " . $e->getMessage());
            throw $e;
        }

    }
}

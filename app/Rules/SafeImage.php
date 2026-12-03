<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Translation\PotentiallyTranslatedString;

class SafeImage implements ValidationRule
{

    // This constructor creates a threshold variable (0.7 = 70%)
    // When we will call this rule we can change the threshold depending on the strictness of the control
    public function __construct(protected float $threshold = 0.7){

    }
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */

    // attribute: name of the field (title,body etc.)
    // value: value that user types
    // fail: The function we call if a violation is detected, in order to stop the saving process and return an error message.
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Checks if value is uploaded file and if upload completed successfully
        if(!$value instanceof UploadedFile || !$value->isValid()){
            return;
        }

        if (!str_starts_with((string) $value->getMimeType(), 'image/')) {
            return;
        }

        try{
            // Gets mime from uploaded image
            // If and checks if it is valid and truthy, else gets as fallback jpeg
            $mimeType = $value->getMimeType() ?: 'image/jpeg';

            // getRealPath(): gets the temporary path of the file in the server
            // file_get_contents(): reads the raw binary bytes of the image
            // base64_encode(): converts the bytes of the image into base64
            $base64 = base64_encode(file_get_contents($value->getRealPath()));

            // Sends an API request to HTTP client
            // Placing in the Header (Bearer Token) the API from Open API that is stored in the config/services.php
            // If OpenAI didn't respond in 15 seconds throws an error
            // Attributes are model and input
            // model: the model that uses to detect hate speech harassment etc.
            // input: the data that user send (image)
            $response = Http::withToken(config('services.openai.key'))
                ->timeout(20)
                ->post('https://api.openai.com/v1/moderations',[
                    'model' => 'omni-moderation-latest',
                    'input' => [
                        [
                            // Informs that the type is an image
                            'type' => 'image_url',
                            // creates the URI
                            'image_url' => [
                                'url' => "data:{$mimeType};base64,{$base64}",
                            ],
                        ]
                    ],
                ]);

            // Checks if the response was successful
            if($response->successful()){

                // From array results get the first array (index=0) and get the key 'flagged'
                // Default 0
                $isFlagged = $response->json('results.0.flagged',0);

                // From array results get the first array (index=0) and get the key 'category_scores'
                // Default an empty array
                $scores = $response->json('results.0.category_scores',[]);

                //It converts the scores into a Laravel Collection and checks whether at least one category has a score greater than the defined threshold.
                $exceedsThreshold = collect($scores)->contains(fn($score) =>
                    is_numeric($score) && $score > $this->threshold
                );

                if($isFlagged || $exceedsThreshold){
                    $fail('The uploaded image violates community guidelines.');
                }

            }else{
                Log::error('OpenAI Image Moderation error: ' . $response->body());
                $fail('Unable to verify the image at the moment. Please try again.');
            }
        }catch (\Exception $e){
            Log::error('OpenAI Image Moderation exception: ' . $e->getMessage());
            $fail('Image verification service is temporarily unavailable.');
        }
    }
}

<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Translation\PotentiallyTranslatedString;

class SafeText implements ValidationRule
{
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
        // Checks if the value that user send is not string, or it is empty to stop the function
        if (!is_string($value) || trim($value) === '') {
            return;
        }

        // Removes HTML tags (div,a,span,p) and HTML entities (&nbpsp; , &copy; , &middot; )
        // After the strip_tags trims the unnecessary spaces
        $plainText = trim(strip_tags(html_entity_decode($value)));

        // Checks if the plain text is empty string to stop the function
        if ($plainText === '') {
            return;
        }

        // From folder config and file blasp gets the profanities ( config/blasp.php/profanities)
        // Stores in the $badWords list
        $badWords = config('blasp.profanities');

        // Checks if the list $badWords is not empty and if it's array
        if (!empty($badWords) && is_array($badWords)) {
            // For every word in the array $badWords trims the unnecessary spaces to keep the text clean
            // Checks if the trimmed word if its empty and pass by
            foreach ($badWords as $word) {
                $word = trim($word);
                if ($word === '') {
                    continue;
                }

                // Creates a pattern to detect only complete autonomous words
                $pattern = '/(?<!\p{L})' . preg_quote($word, '/') . '(?!\p{L})/iu';

                // Checks if the pattern matches in the $plainText (value that user send and processed)
                if (preg_match($pattern, $plainText)) {
                    // If matches, that means that detected a bad word in the content of the user
                    $fail('The text contains inappropriate content.');
                    return;
                }
            }
        }

        // OpenAI Moderation Check
        try {
            // Sends an API request to HTTP client
            // Placing in the Header (Bearer Token) the API from Open API that is stored in the config/services.php
            // If OpenAI didn't respond in 15 seconds throws an error
            // Attributes are model and input
            // model: the model that uses to detect hate speech harassment etc.
            // input: user's input processed and cleaned
            $response = Http::withToken(config('services.openai.key'))
                ->timeout(15)
                ->post('https://api.openai.com/v1/moderations', [
                    'model' => 'omni-moderation-latest',
                    'input' => $plainText,
                ]);

            // If request/response is successful
            if ($response->successful()) {

                // Checks from the array results in the first index the key flagged
                $isFlagged = $response->json('results.0.flagged');

                if ($isFlagged) {
                    // If it is true throws an error
                    $fail('The text violates community standards (e.g., violence, hate speech, harassment).');
                }
            } else {
                // If request/response is not successful throws an error with the raw body of OpenAI
                Log::error('Open AI moderation error: ' . $response->body());
                $fail('There was a problem checking the text. Please try again in a little while.');
            }
        } catch (\Exception $e) {
            Log::error('Open AI moderation exception: ' . $e->getMessage());
            $fail('The control system is currently unavailable. Please try again later.');
        }
    }
}

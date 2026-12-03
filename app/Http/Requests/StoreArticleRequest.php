<?php

namespace App\Http\Requests;

use App\Rules\SafeImage;
use App\Rules\SafeText;
use Illuminate\Foundation\Http\FormRequest;

/**
 * This form request validates the data from Article model
 */
class StoreArticleRequest extends FormRequest
{
    // Return 'true' because we have laravel/breeze authentication and has
    // Laravel/Breeze comes with built-in middleware to protect our routes
    public function authorize(): bool
    {
        return true;
    }

    /**
     * convert the tags string into an array before validation
     *
     */
    protected function prepareForValidation(): void
    {
        // Check if the column tags exists in the post method
        // and if the data are sent as string
        if ($this->has('tags') && is_string($this->tags)) {
            // Explode separates tags with (,)
            // array_map applies the trim method to the data
            // array_filter filters the array to remove the empty data
            $tagsArray = array_filter(array_map('trim', explode(',', $this->tags)));

            // Replaced the raw data with the processed data
            $this->merge([
                'tags' => $tagsArray,
            ]);
        }
    }

    public function rules(): array
    {
        // Use our rule new SafeText() to prevent the user from uploading a bad word
        // Use external library blasp_check to get extra protection for bad words in other languages
        return [
            'title'       => ['required', 'string', 'max:255', new SafeText()],
            'category_id' => ['required', 'exists:categories,id'],
            'body'        => ['required', 'string', new SafeText()],
            'thumbnail'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', new SafeImage(0.7)],
            'tags'        => ['nullable', 'array'],
            'tags.*'      => ['string', 'max:50', new SafeText()],
        ];
    }
}

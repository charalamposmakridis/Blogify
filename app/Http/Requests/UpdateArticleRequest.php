<?php

namespace App\Http\Requests;

use App\Rules\SafeImage;
use App\Rules\SafeText;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * This form request validates the data from Article model for update.
 */
class UpdateArticleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    // We return 'true' because we have laravel/breeze authentication and has
    // Laravel/Breeze comes with built-in middleware to protect our routes
    public function authorize(): bool
    {
        return true;
    }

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

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Use our rule new SafeText() to prevent the user from uploading a bad word
        // Use external library blasp_check to get extra protection for bad words in other languages
        return [
            // We include 'sometimes'  because, if we don't update a field, we don't want it to throw an error.
            'category_id'=>['sometimes','required','exists:categories,id'],
            'title'=>['sometimes','required','string','max:255', new SafeText()],
            'body'=>['sometimes','required','string', new SafeText()],
            'thumbnail'=>['sometimes','image','mimes:png,jpg,jpeg,webp','max:5120', new SafeImage(0.7)],

            'tags'=>['sometimes','nullable','array'],
            'tags.*'=>['sometimes','required','string','max:255', new SafeText()]
        ];
    }
}

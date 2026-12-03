<?php

namespace App\Http\Requests;

use App\Rules\SafeText;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * This form request validates the data from Tag model
 */
class StoreTagRequest extends FormRequest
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
            // We don't check the slug because we will create it in the controller with built-in function
            'name'=>['required','string','max:255', new SafeText()]
        ];
    }
}

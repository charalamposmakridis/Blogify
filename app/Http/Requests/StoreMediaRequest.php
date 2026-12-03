<?php

namespace App\Http\Requests;

use App\Rules\SafeImage;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * This form request validates the data from Media model
 */
class StoreMediaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    // Return 'true' because we have laravel/breeze authentication and has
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
        return [
            // Upload is in the name of the input name attribute (file_path created after validation)
            'upload' => ['required', 'file', 'mimes:png,jpg,jpeg,mp4,mov,pdf', 'max:51200', new SafeImage(0.7)],
            'type' => ['sometimes', 'string', 'in:video,image,pdf']
        ];
    }
}

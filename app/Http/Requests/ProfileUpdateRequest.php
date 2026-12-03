<?php

namespace App\Http\Requests;

use App\Models\User;
use App\Rules\SafeImage;
use App\Rules\SafeText;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     * This form request validates data of User model for update, to keep the Controller clear
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Use our rule new SafeText() to prevent the user from uploading a bad word
        // Use external library blasp_check to get extra protection for bad words in other languages
        return [
            'username' => [
                'required',
                'string',
                'max:255',
                // If the submitted username already belongs to the user same user
                // Performing the update ignore it
                Rule::unique(User::class)->ignore($this->user()->id),
                new SafeText()
            ],
            // Include 'sometimes'  because, if we don't update a field, we don't want it to throw an error.
            'display_name' => ['sometimes', 'nullable', 'string', 'max:255', new SafeText()],
            'short_bio' => ['sometimes', 'nullable', 'string', 'max:2000', new SafeText()],
            'web_links' => ['sometimes', 'nullable', 'array'],
            // Use `.*` because we want to check the elements of the array.
            'web_links.*' => ['sometimes', 'nullable', 'string', 'max:255'],
            'avatar' => ['sometimes', 'nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048', new SafeImage(0.8)],
        ];
    }
}

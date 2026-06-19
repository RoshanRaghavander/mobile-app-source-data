<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WhyBestRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:190'],
            'description' => ['required', 'string', 'max:250'],
            'status'      => ['required', 'numeric', 'max:24'],
            'image'       => $this->route('whyBest.id') ? ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:1024'] : ['required', 'image', 'mimes:jpg,jpeg,png', 'max:1024'],
        ];
    }

    public function messages(): array
    {
        return [
            'image.image' => 'The image must be an image of type: jpg, jpeg, png.',
            'image.mimes' => 'The image must be an image of type: jpg, jpeg, png.',
            'image.max'   => 'The image must not be greater than 2048 KB.'
        ];
    }
}
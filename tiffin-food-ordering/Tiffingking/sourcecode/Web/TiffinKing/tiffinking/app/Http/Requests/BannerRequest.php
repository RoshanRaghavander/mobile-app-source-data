<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BannerRequest extends FormRequest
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
            'banner_title'       => ['required', 'string', 'max:159'],
            'banner_description' => ['required', 'string', 'max:250'],
            'banner_image'       => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048']
        ];
    }
}
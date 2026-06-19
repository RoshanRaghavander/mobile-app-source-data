<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AboutUsRequest extends FormRequest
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
            'about_us_details_page_id' => ['required', 'numeric'],
            'about_us_title'           => ['required', 'string', 'max:159'],
            'about_us_description'     => ['required', 'string', 'max:300'],
            'about_us_image'           => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048']
        ];
    }
}
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CustomerAddressRequest extends FormRequest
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
            'name'         => ['required', 'string'],
            'address'      => ['required', 'string'],
            'phone'        => ['required', 'string'],
            'area_id'      => ['required', 'numeric'],
            'country_code' => ['nullable', 'string'],
        ];
    }
    public function attributes()
    {
        return [
            'area_id' => strtolower(trans('all.label.area'))
        ];
    }
}

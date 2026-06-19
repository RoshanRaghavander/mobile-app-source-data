<?php

namespace App\Http\Requests;

use App\Enums\OrderType;
use App\Rules\ValidJsonOrder;
use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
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
            'number_of_days'  => ['required', 'numeric'],
            'delivery_dates'  => ['required', 'json', new ValidJsonOrder],
            'cart_total'      => ['required', 'numeric'],
            'subtotal'        => ['required', 'numeric'],
            'total_tax'       => ['required', 'numeric'],
            'delivery_charge' => ['required', 'numeric'],
            'total'           => ['required', 'numeric'],
            'source'          => ['required', 'numeric'],
            'items'           => ['required', 'json', new ValidJsonOrder],

            'name'            => ['required', 'string'],
            'address'         => ['required', 'string'],
            'phone'           => ['required', 'string'],
            'area'            => ['required', 'numeric'],
        ];
    }

    public function attributes()
    {
        return [
            'name'           => strtolower(trans('all.label.address_name')),
        ];
    }

    public function messages(): array
    {
        return [
            'number_of_days.required' => 'The days field is required.',
        ];
    }
}
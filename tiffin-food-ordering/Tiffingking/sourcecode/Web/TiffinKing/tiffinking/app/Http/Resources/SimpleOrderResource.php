<?php

namespace App\Http\Resources;


use App\Libraries\AppLibrary;
use Illuminate\Http\Resources\Json\JsonResource;

class SimpleOrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id'                           => $this->id,
            'order_serial_no'              => $this->order_serial_no,
            'order_datetime'               => AppLibrary::datetime($this->order_datetime),
            "total_amount_price"           => AppLibrary::flatAmountFormat($this->total),
            "total_tax"                    => AppLibrary::flatAmountFormat($this->total_tax),
            "discount_amount_price"        => AppLibrary::flatAmountFormat($this->discount),
            "delivery_charge_amount_price" => AppLibrary::flatAmountFormat($this->delivery_charge),
            'payment_method'               => $this->payment_method,
            'payment_status'               => $this->payment_status,
            'transaction'                  => new TransactionResource($this->transaction),
            'status'                       => $this->status,
            'source'                       => $this->source,
            'customer_name'                => $this?->user->name,
            'category_id'                  => $this->category_id,
            'category_name'                => $this->category_name,
        ];
    }
}
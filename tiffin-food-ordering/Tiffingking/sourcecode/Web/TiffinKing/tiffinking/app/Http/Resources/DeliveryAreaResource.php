<?php

namespace App\Http\Resources;

use App\Libraries\AppLibrary;
use Illuminate\Http\Resources\Json\JsonResource;

class DeliveryAreaResource extends JsonResource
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
            "id"                       => $this->id,
            "name"                     => $this->name,
            "delivery_charge"          => $this->delivery_charge,
            "flat_delivery_charge"     => AppLibrary::flatAmountFormat($this->delivery_charge),
            "currency_delivery_charge" => AppLibrary::currencyAmountFormat($this->delivery_charge),
            "convert_delivery_charge"  => AppLibrary::convertAmountFormat($this->delivery_charge),
            "status"                   => $this->status,
        ];
    }
}
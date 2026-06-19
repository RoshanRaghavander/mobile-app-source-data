<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderHistoryResource extends JsonResource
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
            "id"                     => $this->id,
            "order_id"               => $this->order_id,
            "order_item_category_id" => $this->order_item_category_id,
            "delivery_boy_id"        => $this->delivery_boy_id,
            "delivery_boy_name"      => $this?->deliveryBoy?->name,
            "date"                   => $this->date,
            "status"                 => $this->status,
            "status_name"            => $this->status ? trans('orderStatus.' . $this->status) : null,
        ];
    }
}
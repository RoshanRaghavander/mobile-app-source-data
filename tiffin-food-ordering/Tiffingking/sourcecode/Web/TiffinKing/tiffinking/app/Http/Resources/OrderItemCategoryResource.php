<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemCategoryResource extends JsonResource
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
            "category_name"          => $this?->orderItemCategory?->name
        ];
    }
}
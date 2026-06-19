<?php

namespace App\Http\Resources;


use Illuminate\Http\Resources\Json\JsonResource;

class AddressResource extends JsonResource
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
            "id"           => $this->id ?? null,
            "user_id"      => $this->user_id ?? null,
            "name"         => $this->name ?? null,
            "address"      => $this->address ?? null,
            "area_id"      => $this->area_id ?? null,
            "area"         => $this->area ?? null,
            "country_code" => $this->country_code ?? null,
            "phone"        => $this->phone ?? null,
        ];
    }
}
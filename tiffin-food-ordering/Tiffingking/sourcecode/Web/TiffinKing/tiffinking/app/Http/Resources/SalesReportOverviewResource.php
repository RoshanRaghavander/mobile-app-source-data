<?php

namespace App\Http\Resources;


use Illuminate\Http\Resources\Json\JsonResource;

class SalesReportOverviewResource extends JsonResource
{
    public $info;

    public function __construct($info)
    {
        parent::__construct($info);
        $this->info = $info;
    }

    public function toArray($request)
    {
        return [
            "total_orders"           => $this->info['total_orders'],
            "total_earnings"         => $this->info['total_earnings'],
            "total_tax"              => $this->info['total_tax'],
            "total_delivery_charges" => $this->info['total_delivery_charges'],
        ];
    }
}
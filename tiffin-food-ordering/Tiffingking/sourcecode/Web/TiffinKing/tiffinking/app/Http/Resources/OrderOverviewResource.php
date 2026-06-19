<?php

namespace App\Http\Resources;


use Carbon\Carbon;
use App\Libraries\AppLibrary;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderOverviewResource extends JsonResource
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
            "total_sales"          => AppLibrary::currencyAmountFormat($this->info['total_sales']),
            "total_orders"         => $this->info['total_orders'],
            "total_pending_orders" => $this->info['total_pending_orders'],
            "total_cancele_orders" => $this->info['total_cancele_orders']
        ];
    }
}
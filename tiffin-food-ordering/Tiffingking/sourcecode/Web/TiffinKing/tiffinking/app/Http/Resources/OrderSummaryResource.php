<?php

namespace App\Http\Resources;


use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderSummaryResource extends JsonResource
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
            "delivered"        => $this->info['delivered'],
            "on_going"         => $this->info['on_going'],
            "canceled"         => $this->info['canceled'],
            "rejected"         => $this->info['rejected'],
        ];
    }
}
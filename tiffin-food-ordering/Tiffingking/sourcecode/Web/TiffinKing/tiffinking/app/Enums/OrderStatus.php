<?php

namespace App\Enums;

interface OrderStatus
{
    const PENDING          = 1;
    const ACCEPT           = 4;
    const OUT_FOR_DELIVERY = 7;
    const DELIVERED        = 10;
    const CANCELED         = 13;
    const REJECTED         = 16;
    const RETURNED         = 19;
}

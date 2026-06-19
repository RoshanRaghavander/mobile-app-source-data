<?php

use App\Enums\OrderStatus;

return [
    OrderStatus::PENDING          => 'قيد الانتظار',
    OrderStatus::ACCEPT           => 'تم القبول',
    OrderStatus::OUT_FOR_DELIVERY => 'خارج للتوصيل',
    OrderStatus::DELIVERED        => 'تم التوصيل',
    OrderStatus::CANCELED         => 'تم الإلغاء',
    OrderStatus::REJECTED         => 'مرفوض',
    OrderStatus::RETURNED         => 'تم الإرجاع',
];

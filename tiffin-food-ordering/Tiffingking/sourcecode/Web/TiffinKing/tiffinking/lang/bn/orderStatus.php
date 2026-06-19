<?php

use App\Enums\OrderStatus;

return [
    OrderStatus::PENDING          => 'বিচারাধীন',
    OrderStatus::ACCEPT           => 'গ্রহণ করা হয়েছে',
    OrderStatus::OUT_FOR_DELIVERY => 'বিতরণের জন্য রওনা',
    OrderStatus::DELIVERED        => 'বিতরণ সম্পন্ন',
    OrderStatus::CANCELED         => 'বাতিল',
    OrderStatus::REJECTED         => 'প্রত্যাখ্যাত',
    OrderStatus::RETURNED         => 'ফেরত এসেছে',
];

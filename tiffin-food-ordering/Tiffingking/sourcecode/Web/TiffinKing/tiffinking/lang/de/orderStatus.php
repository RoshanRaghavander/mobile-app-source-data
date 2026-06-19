<?php

use App\Enums\OrderStatus;

return [
    OrderStatus::PENDING          => 'Ausstehend',
    OrderStatus::ACCEPT           => 'Akzeptiert',
    OrderStatus::OUT_FOR_DELIVERY => 'Unterwegs zur Lieferung',
    OrderStatus::DELIVERED        => 'Zugestellt',
    OrderStatus::CANCELED         => 'Storniert',
    OrderStatus::REJECTED         => 'Abgelehnt',
    OrderStatus::RETURNED         => 'Zurückgegeben',
];

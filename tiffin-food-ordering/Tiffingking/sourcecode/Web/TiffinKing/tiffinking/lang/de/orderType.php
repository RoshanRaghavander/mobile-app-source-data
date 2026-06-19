<?php

use App\Enums\OrderType;

return [
    OrderType::DELIVERY     => 'Lieferung',
    OrderType::TAKEAWAY     => 'Zum Mitnehmen',
    OrderType::POS          => 'Kasse',
    OrderType::DINING_TABLE => 'Esstisch',
];


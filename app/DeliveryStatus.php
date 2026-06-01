<?php

namespace App;

enum DeliveryStatus: string
{
    case PENDING = 'PENDING';
    case VALIDATED = 'VALIDATED';
    case ASSIGNED = 'ASSIGNED';
    case PICKUP_EN_ROUTE = 'PICKUP_EN_ROUTE';
    case PICKED_UP = 'PICKED_UP';
    case IN_TRANSIT = 'IN_TRANSIT';
    case ARRIVED = 'ARRIVED';
    case DELIVERED = 'DELIVERED';
    case CANCELLED = 'CANCELLED';
    case FAILED = 'FAILED';
    case AWAITING_PAYMENT = 'AWAITING_PAYMENT';
}

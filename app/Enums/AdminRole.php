<?php

namespace App\Enums;

enum AdminRole: string
{
    case SuperAdmin = 'SuperAdmin';
    case WarehouseManager = 'WarehouseManager';
    case ShippingManager = 'ShippingManager';
}

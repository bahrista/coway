<?php

namespace App\Enums;

enum ProductCategory: string
{
    case WaterPurifier = 'water';
    case AirPurifier = 'air';
    case Others = 'others';

    public function label(): string
    {
        return match ($this) {
            self::WaterPurifier => 'Water Purifier',
            self::AirPurifier => 'Air Purifier',
            self::Others => 'Others',
        };
    }

    public function labelId(): string
    {
        return match ($this) {
            self::WaterPurifier => 'Water Purifier',
            self::AirPurifier => 'Air Purifier',
            self::Others => 'Lainnya',
        };
    }
}

<?php

namespace App\Enums;

enum PromoPlacement: string
{
    case Banner = 'banner';
    case Gallery = 'gallery';

    public function label(): string
    {
        return match ($this) {
            self::Banner => 'Banner Slider Utama',
            self::Gallery => 'Galeri Promo',
        };
    }
}

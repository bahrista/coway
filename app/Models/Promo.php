<?php

namespace App\Models;

use App\Enums\PromoPlacement;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable(['image', 'placement', 'sort_order'])]
class Promo extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'placement' => PromoPlacement::class,
            'sort_order' => 'integer',
        ];
    }

    /**
     * @param  Builder<Promo>  $query
     * @return Builder<Promo>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function imageUrl(): string
    {
        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }

        return Storage::disk('public')->url($this->image);
    }

    public function hasLocalImage(): bool
    {
        return ! Str::startsWith($this->image, ['http://', 'https://']);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable([
    'name', 'slug', 'type', 'description', 'price_per_night', 'capacity',
    'total_units', 'facilities', 'photo', 'is_active',
])]
class Room extends Model
{
    protected function casts(): array
    {
        return [
            'facilities' => 'array',
            'is_active' => 'boolean',
            'price_per_night' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Room $room) {
            if (blank($room->slug)) {
                $room->slug = static::uniqueSlug($room->name);
            }
        });
    }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'kamar';
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Foto kamar. Memakai unggahan admin bila ada, kalau tidak
     * memakai foto contoh yang tersimpan di public/images.
     */
    public function imageUrl(): string
    {
        if ($this->photo) {
            return asset('storage/'.$this->photo);
        }

        $name = Str::lower($this->name);

        return asset('images/'.match (true) {
            Str::contains($name, ['anggrek', 'deluxe', 'villa']) => 'room-1.jpg',
            Str::contains($name, ['bougenville', 'family', 'keluarga']) => 'room-3.jpg',
            default => 'room-2.jpg',
        });
    }

    protected function priceLabel(): Attribute
    {
        return Attribute::get(fn () => 'Rp '.number_format($this->price_per_night, 0, ',', '.'));
    }
}

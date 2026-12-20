<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'code', 'user_id', 'guest_name', 'guest_phone', 'room_id', 'check_in', 'check_out', 'nights', 'guests',
    'total_price', 'status', 'payment_status', 'payment_method', 'paid_at',
    'verified_by', 'notes',
])]
class Booking extends Model
{
    public const STATUS_MENUNGGU = 'menunggu';

    public const STATUS_DIKONFIRMASI = 'dikonfirmasi';

    public const STATUS_CHECK_IN = 'check_in';

    public const STATUS_SELESAI = 'selesai';

    public const STATUS_DIBATALKAN = 'dibatalkan';

    protected function casts(): array
    {
        return [
            'check_in' => 'date',
            'check_out' => 'date',
            'paid_at' => 'datetime',
            'total_price' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Booking $booking) {
            if (blank($booking->code)) {
                $booking->code = static::generateCode();
            }
        });
    }

    public static function generateCode(): string
    {
        do {
            $code = 'BK'.now()->format('ymd').strtoupper(Str::random(5));
        } while (static::where('code', $code)->exists());

        return $code;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', [
            self::STATUS_MENUNGGU,
            self::STATUS_DIKONFIRMASI,
            self::STATUS_CHECK_IN,
        ]);
    }

    /**
     * @return array<string, string>
     */
    public static function statusOptions(): array
    {
        return [
            self::STATUS_MENUNGGU => 'Menunggu konfirmasi',
            self::STATUS_DIKONFIRMASI => 'Dikonfirmasi',
            self::STATUS_CHECK_IN => 'Sudah check-in',
            self::STATUS_SELESAI => 'Selesai',
            self::STATUS_DIBATALKAN => 'Dibatalkan',
        ];
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU => 'Menunggu konfirmasi',
            self::STATUS_DIKONFIRMASI => 'Dikonfirmasi',
            self::STATUS_CHECK_IN => 'Sudah check-in',
            self::STATUS_SELESAI => 'Selesai',
            self::STATUS_DIBATALKAN => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU => 'amber',
            self::STATUS_DIKONFIRMASI => 'sky',
            self::STATUS_CHECK_IN => 'brand',
            self::STATUS_SELESAI => 'slate',
            default => 'rose',
        };
    }

    public function paymentLabel(): string
    {
        return $this->payment_status === 'lunas' ? 'Lunas' : 'Bayar di tempat';
    }

    /**
     * Nama pemesan yang diisi saat booking, dengan fallback ke nama akun.
     */
    public function guestName(): string
    {
        return $this->guest_name ?: ($this->user?->name ?? '-');
    }

    /**
     * Nomor HP pemesan, dengan fallback ke nomor akun.
     */
    public function guestPhone(): ?string
    {
        return $this->guest_phone ?: $this->user?->phone;
    }

    public function isCancellable(): bool
    {
        return in_array($this->status, [self::STATUS_MENUNGGU, self::STATUS_DIKONFIRMASI], true)
            && $this->check_in->isFuture();
    }

    public function getRouteKeyName(): string
    {
        return 'code';
    }
}

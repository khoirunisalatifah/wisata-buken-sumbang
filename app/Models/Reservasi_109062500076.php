<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    public const STATUS_DIKONFIRMASI = 'Dikonfirmasi';
    public const STATUS_SELESAI = 'Selesai';
    public const STATUS_DIBATALKAN = 'Dibatalkan';

    protected $table = 'reservasis';

    protected $fillable = [
        'kode_reservasi',
        'nama_tamu',
        'no_hp',
        'jenis',
        'nama_layanan',
        'tanggal_reservasi',
        'tanggal_checkout',
        'jumlah_tamu',
        'harga_per_malam',
        'total_harga',
        'status',
        'avatar_path',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_reservasi' => 'date',
            'tanggal_checkout' => 'date',
            'jumlah_tamu' => 'integer',
            'harga_per_malam' => 'integer',
            'total_harga' => 'integer',
        ];
    }

    /**
     * Filter reservasi berdasarkan nama tamu dan status.
     */
    public function scopeFilter(Builder $query, ?string $search, ?string $status): Builder
    {
        return $query
            ->when(filled($search), function (Builder $builder) use ($search) {
                $builder->where('nama_tamu', 'like', '%' . trim($search) . '%');
            })
            ->when(filled($status) && $status !== 'Semua status', function (Builder $builder) use ($status) {
                $builder->where('status', $status);
            });
    }

    /**
     * Format tanggal reservasi ke format Indonesia, mis. "24 Oktober 2026".
     */
    public function getTanggalFormattedAttribute(): string
    {
        return $this->tanggal_reservasi?->locale('id')->translatedFormat('d F Y') ?? '-';
    }

    /**
     * Konfigurasi tampilan badge status agar konsisten di seluruh view admin.
     */
    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            self::STATUS_SELESAI => [
                'bg' => 'bg-[#ebf5ee]',
                'dot' => 'bg-[#286343]',
                'text' => 'text-[#286343]',
            ],
            self::STATUS_DIBATALKAN => [
                'bg' => 'bg-[#f1ced6]',
                'dot' => 'bg-[#e74434]',
                'text' => 'text-[#e74434]',
            ],
            default => [
                'bg' => 'bg-[#e8f6f7]',
                'dot' => 'bg-[#0e9aa7]',
                'text' => 'text-[#0e9aa7]',
            ],
        };
    }
}

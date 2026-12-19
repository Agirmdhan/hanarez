<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;

class Kamar extends Model
{
    protected $table = 'kamars';
    protected $primaryKey = 'id_kamar';
    public const NOMINAL_DEFAULT = 1900000;

    public const RUMAH_BESAR = 'Rumah Besar';

    /** Lokasi dan jumlah unit yang disewakan (urutan juga dipakai untuk tampilan). */
    public const LOKASI = [
        'Pancoran' => 6,
        'Tebet' => 7,
        'Cikarang' => 3,
        self::RUMAH_BESAR => 1,
    ];

    /** Harga standar: per bulan untuk kamar, per tahun untuk Rumah Besar. */
    public const HARGA = [
        'Pancoran' => 1900000,
        'Tebet' => 2000000,
        'Cikarang' => 1500000,
        self::RUMAH_BESAR => 15000000,
    ];

    protected $fillable = ['nomor_kamar', 'lokasi', 'tipe', 'harga', 'fasilitas', 'status'];

    public function getNamaLengkapAttribute(): string
    {
        return $this->isTahunan()
            ? self::labelLokasi(self::RUMAH_BESAR)
            : "{$this->lokasi} - Kamar {$this->nomor_kamar}";
    }

    /** Rumah Besar hanya disewakan tahunan. */
    public function isTahunan(): bool
    {
        return $this->lokasi === self::RUMAH_BESAR;
    }

    public static function labelLokasi(string $lokasi): string
    {
        return $lokasi === self::RUMAH_BESAR ? 'Rumah Besar Cikarang' : $lokasi;
    }

    public function getHargaLabelAttribute(): string
    {
        return 'Rp '.number_format($this->tagihan_bulanan, 0, ',', '.')
            .($this->isTahunan() ? ' / tahun' : ' / bulan');
    }

    /** Catatan yang ditampilkan ke pengguna. */
    public function getCatatanAttribute(): ?string
    {
        return $this->isTahunan()
            ? 'Rumah Besar hanya bisa disewa tahunan, tidak bisa bulanan.'
            : null;
    }

    /** Nominal satu periode tagihan (bulanan; tahunan untuk Rumah Besar). Jika harga 0, pakai harga standar lokasi. */
    public function getTagihanBulananAttribute(): float
    {
        return (float) $this->harga > 0
            ? (float) $this->harga
            : (float) (self::HARGA[$this->lokasi] ?? self::NOMINAL_DEFAULT);
    }

    public static function urutkan(Collection $kamars): Collection
    {
        $order = array_keys(self::LOKASI);
        $rank = fn (Kamar $k) => [
            ($i = array_search($k->lokasi, $order, true)) === false ? 99 : $i,
            (int) $k->nomor_kamar,
            $k->nomor_kamar,
        ];

        return $kamars->sort(fn ($a, $b) => $rank($a) <=> $rank($b))->values();
    }

    public function penghuni(): HasOne
    {
        return $this->hasOne(User::class, 'id_kamar', 'id_kamar')
            ->where('role', 'penghuni')
            ->where('status_pendaftaran', 'aktif');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'id_kamar', 'id_kamar');
    }

    public function laporans(): HasMany
    {
        return $this->hasMany(Laporan::class, 'id_kamar', 'id_kamar');
    }

    public static function ensureDefaultRooms(): void
    {
        $existing = static::query()->get(['lokasi', 'nomor_kamar'])
            ->map(fn ($k) => $k->lokasi.'|'.$k->nomor_kamar)
            ->all();

        foreach (self::LOKASI as $lokasi => $jumlah) {
            for ($number = 1; $number <= $jumlah; $number++) {
                if (in_array($lokasi.'|'.$number, $existing, true)) {
                    continue;
                }

                static::create([
                    'lokasi' => $lokasi,
                    'nomor_kamar' => (string) $number,
                    'tipe' => $lokasi === self::RUMAH_BESAR ? 'Rumah Besar' : 'Standar',
                    'harga' => self::HARGA[$lokasi],
                    'status' => 'Tersedia',
                ]);
            }
        }
    }
}

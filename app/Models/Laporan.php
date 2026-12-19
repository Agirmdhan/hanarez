<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Laporan extends Model
{
    protected $table = 'laporans';
    protected $primaryKey = 'id_laporan';

    public const STATUS_LABEL = [
        'aktif' => 'Menunggu',
        'proses' => 'Diproses',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    public function getRouteKeyName(): string
    {
        return 'id_laporan';
    }

    protected $fillable = [
        'id_user',
        'id_kamar',
        'nama_penghuni',
        'email_penghuni',
        'kamar_penghuni',
        'judul',
        'deskripsi',
        'foto',
        'status',
    ];

    protected $casts = [
        'foto' => 'array',
    ];

    protected static function booted(): void
    {
        // Simpan salinan data penghuni agar riwayat tetap terbaca setelah akun dihapus.
        static::creating(function (Laporan $laporan) {
            if ($laporan->id_user && ! $laporan->nama_penghuni) {
                $user = User::find($laporan->id_user);

                if ($user) {
                    $laporan->nama_penghuni = $user->name;
                    $laporan->email_penghuni = $user->email;
                }
            }

            if ($laporan->id_kamar && ! $laporan->kamar_penghuni) {
                $laporan->kamar_penghuni = Kamar::find($laporan->id_kamar)?->nama_lengkap;
            }
        });
    }

    public function getNamaTampilAttribute(): string
    {
        return $this->user?->name ?? $this->nama_penghuni ?? 'Pengguna dihapus';
    }

    public function getEmailTampilAttribute(): string
    {
        return $this->user?->email ?? $this->email_penghuni ?? '-';
    }

    public function getKamarTampilAttribute(): string
    {
        return $this->kamar?->nama_lengkap ?? $this->kamar_penghuni ?? '-';
    }

    public function getAkunDihapusAttribute(): bool
    {
        return $this->id_user === null;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABEL[$this->status] ?? ucfirst((string) $this->status);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class, 'id_kamar', 'id_kamar');
    }
}

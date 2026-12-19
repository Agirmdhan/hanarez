<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayarans';
    protected $primaryKey = 'id_pembayaran';

    public function getRouteKeyName(): string
    {
        return 'id_pembayaran';
    }

    protected $fillable = [
        'id_user',
        'nama_penghuni',
        'email_penghuni',
        'kamar_penghuni',
        'bulan',
        'nominal',
        'bukti_pembayaran',
        'status',
        'verified_at',
    ];

    protected static function booted(): void
    {
        // Simpan salinan data penghuni agar riwayat tetap terbaca setelah akun dihapus.
        static::creating(function (Pembayaran $pembayaran) {
            if ($pembayaran->id_user && ! $pembayaran->nama_penghuni) {
                $user = User::with('kamar')->find($pembayaran->id_user);

                if ($user) {
                    $pembayaran->nama_penghuni = $user->name;
                    $pembayaran->email_penghuni = $user->email;
                    $pembayaran->kamar_penghuni = $user->kamar?->nama_lengkap;
                }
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
        return $this->user?->kamar?->nama_lengkap ?? $this->kamar_penghuni ?? '-';
    }

    public function getAkunDihapusAttribute(): bool
    {
        return $this->id_user === null;
    }

    protected function casts(): array
    {
        return [
            'nominal' => 'decimal:2',
            'verified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}

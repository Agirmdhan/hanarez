<?php

namespace App\Models;

use App\Notifications\ResetPasswordNotification;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // Menentukan nama primary key sesuai migrasi
    protected $primaryKey = 'id_user';

    // Mendefinisikan kolom yang boleh diisi (mass assignable)
    protected $fillable = [
        'name',
        'nama',
        'id_kamar',
        'email',
        'password',
        'role',
        'status',
        'status_pendaftaran',
        'syarat_ketentuan',
        'payment_deadline',
        'payment_completed_at',
        'bukti_transfer',
    ];

    // Menyembunyikan kolom sensitif
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Akses properti name agar dapat menggunakan field nama di database
    public function getNameAttribute(): ?string
    {
        return $this->attributes['nama'] ?? null;
    }

    public function setNameAttribute(string $value): void
    {
        $this->attributes['nama'] = $value;
    }

    public function getIdAttribute(): ?int
    {
        return $this->attributes['id_user'] ?? null;
    }

    /**
     * Override method sendPasswordResetNotification untuk custom email.
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    /**
     * Batas waktu pembayaran awal (jam) sejak registrasi.
     */
    public const PAYMENT_WINDOW_HOURS = 24;

    public function isPaymentExpired(): bool
    {
        if ($this->role !== 'penghuni') {
            return false;
        }

        if ($this->status_pendaftaran === 'expired') {
            return true;
        }

        return $this->status_pendaftaran === 'pending'
            && $this->payment_deadline !== null
            && now()->gt($this->payment_deadline);
    }

    /**
     * Tandai akun sebagai expired (belum bayar dalam 1x24 jam) dan lepaskan kamar yang dipesan.
     */
    public function expireRegistration(): void
    {
        if ($this->status_pendaftaran !== 'pending') {
            return;
        }

        DB::transaction(function () {
            $kamarId = $this->id_kamar;

            // id_kamar unik di tabel users, jadi harus dilepas agar kamar bisa dipesan orang lain.
            $this->update([
                'status_pendaftaran' => 'expired',
                'id_kamar' => null,
            ]);

            if ($kamarId) {
                Kamar::where('id_kamar', $kamarId)
                    ->where('status', 'Dipesan')
                    ->update(['status' => 'Tersedia']);
            }
        });
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class, 'id_kamar', 'id_kamar');
    }

    public function penghuni(): HasOne
    {
        return $this->hasOne(Penghuni::class, 'id_user', 'id_user');
    }

    public function pembayarans(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_user', 'id_user');
    }

    public function pembayaranBulanIni(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'id_user', 'id_user')
            ->where('bulan', now()->format('Y-m'));
    }

    public function pembayaranTagihanAktif(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'id_user', 'id_user')
            ->where('status', 'menunggu')
            ->latest('bulan');
    }

    public function laporans(): HasMany
    {
        return $this->hasMany(Laporan::class, 'id_user', 'id_user');
    }

    public function laporanAktif(): HasMany
    {
        return $this->hasMany(Laporan::class, 'id_user', 'id_user')
            ->whereIn('status', ['aktif', 'proses']);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'payment_deadline' => 'datetime',
            'payment_completed_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}

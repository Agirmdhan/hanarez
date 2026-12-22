<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\User;
use App\Notifications\TagihanBulanDepanNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReminderController extends Controller
{
    public function remind(User $penghuni): RedirectResponse
    {
        try {
            if ($penghuni->role !== 'penghuni' || $penghuni->status_pendaftaran !== 'aktif') {
                return redirect()->back()->with('error', 'Penghuni tidak valid.');
            }

            if (!$penghuni->kamar) {
                return redirect()->back()->with('error', 'Penghuni tidak memiliki kamar.');
            }

            // Cari tagihan terakhir penghuni untuk menentukan bulan berikutnya
            $tagihanTerakhir = Pembayaran::where('id_user', $penghuni->id_user)
                ->orderByDesc('bulan')
                ->first();

            if ($tagihanTerakhir) {
                // Jika ada tagihan terakhir, buat untuk bulan depannya tagihan tersebut
                $bulanTarget = \Carbon\Carbon::parse($tagihanTerakhir->bulan)->addMonth()->format('Y-m');
            } else {
                // Jika belum pernah ada tagihan, buat untuk bulan depan dari sekarang
                $bulanTarget = now()->addMonth()->format('Y-m');
            }

            $hargaKamar = $penghuni->kamar->harga;

            DB::transaction(function () use ($penghuni, $bulanTarget, $hargaKamar) {
                // Cek apakah sudah ada tagihan untuk bulan target (mencegah double click)
                $pembayaran = Pembayaran::firstOrCreate(
                    [
                        'id_user' => $penghuni->id_user,
                        'bulan' => $bulanTarget,
                    ],
                    [
                        'nama_penghuni' => $penghuni->name,
                        'email_penghuni' => $penghuni->email,
                        'kamar_penghuni' => $penghuni->kamar->nama_lengkap,
                        'nominal' => $hargaKamar,
                        'status' => 'menunggu',
                    ]
                );

                Log::info("Tagihan dibuat", [
                    'id_pembayaran' => $pembayaran->id_pembayaran,
                    'id_user' => $penghuni->id_user,
                    'bulan' => $bulanTarget,
                    'nominal' => $hargaKamar,
                    'status' => 'menunggu',
                ]);

                // Kirim notifikasi
                $penghuni->notify(new TagihanBulanDepanNotification($bulanTarget, $hargaKamar));
            });

            return redirect()->back()->with('success', 'Pengingat tagihan ' . $bulanTarget . ' berhasil dikirim ke ' . $penghuni->name . '.');
        } catch (\Exception $e) {
            Log::error('Error di ReminderController: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}

